<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\AnnouncementRead;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class AnnouncementService
{
    public function activeAcademicYear(): ?AcademicYear
    {
        // Use the same logic as AcademicYearContext::current()
        $today = now()->toDateString();

        return AcademicYear::orderByDesc('starting_date')
            ->where('starting_date', '<=', $today)
            ->where('expiry_date', '>=', $today)
            ->first()
            ?? AcademicYear::orderByDesc('starting_date')->first();
    }

    public function announcementsForAudience(string $audience, ?int $limit = null): Builder
    {
        $activeYear = $this->activeAcademicYear();
        $query = Announcement::query()->with('attachments');

        if (! $activeYear) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('academic_year_id', $activeYear->id)
            ->whereIn('audience', $this->visibleAudienceValues($audience))
            ->latest();

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query;
    }

    public function announcementsForCurrentUser(?int $limit = null): Builder
    {
        $context = $this->currentUserContext();

        return $this->announcementsForAudience($context['audience'] ?? 'public', $limit);
    }

    public function unreadFor(string $guard, Authenticatable $user): Collection
    {
        return $this->unreadQuery($guard, $user)->get();
    }

    public function unreadForCurrentUser(): Collection
    {
        $context = $this->currentUserContext();

        return $context
            ? $this->unreadFor($context['guard'], $context['user'])
            : collect();
    }

    public function unreadCountForCurrentUser(): int
    {
        $context = $this->currentUserContext();

        return $context
            ? $this->unreadQuery($context['guard'], $context['user'])->count()
            : 0;
    }

    public function currentUserContext(?string $preferredGuard = null): ?array
    {
        $allowedGuards = ['admin', 'staff', 'teacher', 'student', 'client'];
        if ($preferredGuard !== null && ! in_array($preferredGuard, $allowedGuards, true)) {
            return null;
        }

        $preferredGuard ??= match (true) {
            request()->routeIs('admin.*') => 'admin',
            request()->routeIs('staff.*', 'secretary.*', 'dos.*') => 'staff',
            request()->routeIs('teacher.*') => 'teacher',
            request()->routeIs('student.*', 'tokens.*', 'subscriptions.*') => 'student',
            request()->routeIs('client.*', 'public.subscriptions.*', 'public.tokens.*') => 'client',
            default => null,
        };

        $guards = array_values(array_unique(array_filter([
            $preferredGuard,
            ...$allowedGuards,
        ])));

        foreach ($guards as $guard) {
            $user = Auth::guard($guard)->user();

            if ($user) {
                return [
                    'guard' => $guard,
                    'user' => $user,
                    'audience' => $this->audienceForGuard($guard, $user),
                ];
            }
        }

        return null;
    }

    public function markAsRead(Announcement $announcement, string $guard, Authenticatable $user): void
    {
        $audience = $this->audienceForGuard($guard, $user);
        $isVisible = $this->announcementsForAudience($audience)
            ->whereKey($announcement->getKey())
            ->exists();

        abort_unless($isVisible, 404);

        AnnouncementRead::firstOrCreate(
            [
                'announcement_id' => $announcement->id,
                'guard_name' => $guard,
                'recipient_id' => $user->getAuthIdentifier(),
            ],
            ['read_at' => now()]
        );
    }

    public function audienceForGuard(string $guard, Authenticatable $user): string
    {
        return match ($guard) {
            'admin' => 'admin',
            'teacher' => 'teachers',
            'student' => 'students',
            'client' => 'clients',
            'staff' => match (strtolower((string) ($user->role ?? ''))) {
                'dos' => 'dos',
                'accountant' => 'accountant',
                default => 'staff',
            },
            default => 'public',
        };
    }

    private function unreadQuery(string $guard, Authenticatable $user): Builder
    {
        $audience = $this->audienceForGuard($guard, $user);
        $readAnnouncementIds = AnnouncementRead::query()
            ->select('announcement_id')
            ->where('guard_name', $guard)
            ->where('recipient_id', $user->getAuthIdentifier());

        return $this->announcementsForAudience($audience)
            ->whereNotIn('id', $readAnnouncementIds);
    }

    private function visibleAudienceValues(string $audience): array
    {
        if ($audience === 'public') {
            return ['public', 'all'];
        }

        if ($audience === 'all') {
            return ['all'];
        }

        // For specific audiences, only include that audience (not 'all' or 'public')
        // This ensures teachers-only announcements don't show to staff
        $values = [$audience];

        if (in_array($audience, ['dos', 'accountant'], true)) {
            $values[] = 'staff';
        }

        return array_values(array_unique($values));
    }
}
