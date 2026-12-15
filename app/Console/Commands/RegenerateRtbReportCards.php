<?php

namespace App\Console\Commands;

use App\Models\ReportCard;
use App\Models\Course;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RegenerateRtbReportCards extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reportcards:regenerate-rtb
                            {--dry-run : List cards that would be regenerated without making changes}
                            {--course-id= : Regenerate only for specific course}
                            {--term-id= : Regenerate only for specific term}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Regenerate pending RTB report cards with corrected module grouping';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $courseId = $this->option('course-id');
        $termId = $this->option('term-id');

        $this->info($dryRun ? 'DRY RUN MODE - No changes will be made' : 'LIVE MODE - Changes will be applied');
        $this->newLine();

        // Build query for RTB report cards
        $query = ReportCard::with(['course', 'term', 'student'])
            ->where('status', 'pending') // Only pending cards
            ->whereHas('course', function ($q) {
                $q->where('course_type', 'like', '%rtb%');
            });

        if ($courseId) {
            $query->where('course_id', $courseId);
            $this->info("Filtering by course ID: {$courseId}");
        }

        if ($termId) {
            $query->where('term_id', $termId);
            $this->info("Filtering by term ID: {$termId}");
        }

        $reportCards = $query->get();

        $totalCount = $reportCards->count();
        $this->info("Found {$totalCount} pending RTB report cards to regenerate");
        $this->newLine();

        if ($totalCount === 0) {
            $this->warn('No report cards found matching criteria.');
            return 0;
        }

        // Check for approved/printed cards that would be affected
        $approvedOrPrintedQuery = ReportCard::with(['course', 'term', 'student'])
            ->whereIn('status', ['approved', 'printed'])
            ->whereHas('course', function ($q) {
                $q->where('course_type', 'like', '%rtb%');
            });

        if ($courseId) {
            $approvedOrPrintedQuery->where('course_id', $courseId);
        }

        if ($termId) {
            $approvedOrPrintedQuery->where('term_id', $termId);
        }

        $approvedOrPrinted = $approvedOrPrintedQuery->get();

        if ($approvedOrPrinted->count() > 0) {
            $this->warn('The following approved/printed RTB cards would be affected but will NOT be changed:');
            $this->table(
                ['ID', 'Student', 'Course', 'Term', 'Status'],
                $approvedOrPrinted->map(fn ($rc) => [
                    $rc->id,
                    $rc->student->full_name ?? 'Unknown',
                    $rc->course->course_name ?? 'Unknown',
                    $rc->term->name ?? 'Unknown',
                    $rc->status,
                ])->toArray()
            );
            $this->newLine();
            $this->info('To regenerate these cards, set them back to pending first.');
            $this->newLine();
        }

        if ($dryRun) {
            $this->info('Cards that would be regenerated:');
            $this->table(
                ['ID', 'Student', 'Course', 'Term', 'Current Status'],
                $reportCards->map(fn ($rc) => [
                    $rc->id,
                    $rc->student->full_name ?? 'Unknown',
                    $rc->course->course_name ?? 'Unknown',
                    $rc->term->name ?? 'Unknown',
                    $rc->status,
                ])->toArray()
            );
            $this->newLine();
            $this->info('Run without --dry-run to apply changes.');
            return 0;
        }

        // Confirm before proceeding
        if (!$this->confirm("Are you sure you want to regenerate {$totalCount} report cards?")) {
            $this->info('Operation cancelled.');
            return 0;
        }

        $regenerated = 0;
        $failed = 0;

        foreach ($reportCards as $reportCard) {
            try {
                DB::beginTransaction();

                // Delete existing subjects
                $reportCard->subjects()->delete();

                // Regenerate with new logic
                app(\App\Http\Controllers\ReportCardController::class)->generateReportCardData($reportCard);

                DB::commit();
                $regenerated++;
                $this->line("✓ Regenerated card #{$reportCard->id} for {$reportCard->student->full_name}");
            } catch (\Exception $e) {
                DB::rollBack();
                $failed++;
                $this->error("✗ Failed to regenerate card #{$reportCard->id}: {$e->getMessage()}");
            }
        }

        $this->newLine();
        $this->info("Regeneration complete: {$regenerated} succeeded, {$failed} failed");

        // Recalculate class positions for affected courses/terms
        if ($regenerated > 0) {
            $this->newLine();
            $this->info('Recalculating class positions...');

            $affectedCohorts = $reportCards->map(fn ($rc) => [
                'course_id' => $rc->course_id,
                'academic_year_id' => $rc->academic_year_id,
                'term_id' => $rc->term_id,
            ])->unique(function ($item) {
                return $item['course_id'] . '-' . $item['academic_year_id'] . '-' . $item['term_id'];
            });

            foreach ($affectedCohorts as $cohort) {
                try {
                    ReportCard::recalculatePositionsForCohort(
                        (int) $cohort['course_id'],
                        (int) $cohort['academic_year_id'],
                        (int) $cohort['term_id']
                    );
                    $this->line("✓ Recalculated positions for course {$cohort['course_id']}, term {$cohort['term_id']}");
                } catch (\Exception $e) {
                    $this->error("✗ Failed to recalculate positions: {$e->getMessage()}");
                }
            }
        }

        return $failed > 0 ? 1 : 0;
    }
}
