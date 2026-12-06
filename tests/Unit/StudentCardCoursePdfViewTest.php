<?php

namespace Tests\Unit;

use App\Models\SchoolInformation;
use App\Models\Student;
use App\Models\StudentCard;
use Tests\TestCase;

class StudentCardCoursePdfViewTest extends TestCase
{
    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l9sAAAAASUVORK5CYII=';

    public function test_course_pdf_renders_both_card_sides_with_student_contacts_on_the_back(): void
    {
        $student = new Student();
        $student->forceFill([
            'full_name' => 'Aline Example',
            'reg_number' => 'ESA-1001',
            'phone' => '+250788123456',
            'email' => 'aline@example.com',
        ]);

        $card = new StudentCard([
            'id' => 12,
            'student_id' => 7,
            'reg_number' => 'ESA-1001',
            'course' => 'Computer Science',
            'branch' => 'Main Campus',
            'academic_year' => '2026',
            'created_at' => now(),
        ]);
        $card->setRelation('student', $student);

        $viewData = [
            'cards' => collect([$card]),
            'course' => null,
            'schoolInfo' => new SchoolInformation(),
            'schoolName' => 'Excellent Servant Academy',
            'schoolAddress' => 'Kigali',
            'schoolPhone' => '+250788000000',
            'schoolEmail' => 'info@example.com',
            'schoolWebsite' => 'https://example.com',
            'logoUrl' => 'data:image/png;base64,' . self::PNG_1X1,
            'fallbackLogoUrl' => 'data:image/png;base64,' . self::PNG_1X1,
            'signatureUrl' => null,
        ];
        $html = view('students.course-student-cards-pdf', $viewData)->render();
        $pdfContents = \Barryvdh\DomPDF\Facade\Pdf::loadView('students.course-student-cards-pdf', $viewData)
            ->setPaper([0, 0, 85.6 * 72 / 25.4, 53.98 * 72 / 25.4])
            ->output();

        $frontStart = strpos($html, 'class="cr80-card cr80-front"');
        $backStart = strpos($html, 'class="cr80-card cr80-back"');

        $this->assertNotFalse($frontStart);
        $this->assertNotFalse($backStart);
        $this->assertStringNotContainsString('aline@example.com', substr($html, $frontStart, $backStart - $frontStart));
        $this->assertStringNotContainsString('+250788123456', substr($html, $frontStart, $backStart - $frontStart));
        $this->assertStringContainsString('+250788123456', substr($html, $backStart));
        $this->assertStringContainsString('aline@example.com', substr($html, $backStart));
        $this->assertStringContainsString('Come to learn, serve with confidence', $html);
        $this->assertStringContainsString('data:image/png;base64,' . self::PNG_1X1, $html);
        $this->assertStringContainsString('data-fallback-src="data:image/png;base64,' . self::PNG_1X1 . '"', $html);
        $this->assertStringNotContainsString('linear-gradient', $html);
        $this->assertStringStartsWith('%PDF-', $pdfContents);
        $pageObjects = preg_match_all('/\/Type\s*\/Page\b/', $pdfContents);
        $this->assertSame(2, $pageObjects);
    }
}
