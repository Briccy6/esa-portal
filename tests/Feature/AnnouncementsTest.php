<?php

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Staff;
use App\Services\AnnouncementService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->activeYear = AcademicYear::create([
        'year' => 'Current Year',
        'starting_date' => today()->subDays(30),
        'expiry_date' => today()->addDays(30),
        'is_ongoing' => false,
    ]);

    $this->expiredYear = AcademicYear::create([
        'year' => 'Previous Year',
        'starting_date' => today()->subYears(2),
        'expiry_date' => today()->subYears(1),
        'is_ongoing' => false,
    ]);

    $this->dos = new Staff(['role' => 'DOS']);
    $this->dos->setAttribute('id', 31001);
});

it('limits staff announcements to the active year and their audience', function () {
    foreach (['dos', 'staff', 'public', 'all', 'accountant', 'teachers'] as $audience) {
        Announcement::create([
            'title' => ucfirst($audience),
            'audience' => $audience,
            'content' => 'Announcement content',
            'academic_year_id' => $this->activeYear->id,
        ]);
    }

    Announcement::create([
        'title' => 'Previous year',
        'audience' => 'all',
        'content' => 'Old announcement',
        'academic_year_id' => $this->expiredYear->id,
    ]);

    $audiences = app(AnnouncementService::class)
        ->announcementsForAudience('dos')
        ->pluck('audience')
        ->all();

    expect($audiences)->toContain('dos', 'staff', 'public', 'all')
        ->not->toContain('accountant', 'teachers');
    expect(count($audiences))->toBe(4);
});

it('keeps announcements unread for each role account until that account marks them read', function () {
    $announcement = Announcement::create([
        'title' => 'DOS notice',
        'audience' => 'dos',
        'content' => 'Please review this notice.',
        'academic_year_id' => $this->activeYear->id,
    ]);

    $service = app(AnnouncementService::class);
    $anotherDosAccount = new Staff(['role' => 'DOS']);
    $anotherDosAccount->setAttribute('id', 31002);

    expect($service->unreadFor('staff', $this->dos)->pluck('id'))->toContain($announcement->id);

    $service->markAsRead($announcement, 'staff', $this->dos);

    expect($service->unreadFor('staff', $this->dos)->pluck('id'))->not->toContain($announcement->id)
        ->and($service->unreadFor('staff', $anotherDosAccount)->pluck('id'))->toContain($announcement->id);
});
