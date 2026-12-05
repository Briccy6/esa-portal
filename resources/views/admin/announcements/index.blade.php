@extends('admin.layout')

@section('title', 'Announcements')

@section('content')
<section class="announcement-list">
    <header class="announcement-list__hero">
        <div>
            <p class="announcement-list__eyebrow">Communication / Notice desk</p>
            <h1>Announcements</h1>
            <p>Publish year-specific updates for the right school community.</p>
        </div>
        <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2" aria-hidden="true"></i>New announcement
        </a>
    </header>

    <div class="announcement-list__year">
        <i class="fas fa-calendar-alt" aria-hidden="true"></i>
        <span>Showing active academic year</span>
        <strong>{{ $academicYear->year ?? 'No active academic year' }}</strong>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="announcement-list__table-wrap">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">Announcement</th>
                    <th scope="col">Audience</th>
                    <th scope="col">Attachments</th>
                    <th scope="col">Published</th>
                    <th scope="col">Sender</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $announcement)
                    <tr>
                        <td>
                            <strong class="announcement-list__title">{{ $announcement->title }}</strong>
                            <span class="announcement-list__preview">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 110) }}</span>
                        </td>
                        <td><span class="announcement-list__audience">{{ \App\Models\Announcement::AUDIENCES[$announcement->audience] ?? ucfirst($announcement->audience) }}</span></td>
                        <td>{{ $announcement->attachments->count() + (int) (bool) $announcement->attachment }}</td>
                        <td>{{ $announcement->created_at?->format('d M Y') }}</td>
                        <td>{{ $announcement->sender ?: '—' }}</td>
                        <td class="text-end">
                            <div class="announcement-list__actions">
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST"
                                      onsubmit="return confirm('Delete this announcement and its attachments?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="announcement-list__empty">
                            <i class="fas fa-inbox" aria-hidden="true"></i>
                            <strong>No announcements for this academic year</strong>
                            <span>Published messages from other academic years are intentionally hidden.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<style>
    .announcement-list { max-width: 1420px; margin: 0 auto; color: #19382d; }
    .announcement-list__hero { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; padding: 1.6rem; border: 1px solid #dfe8df; border-radius: 18px; background: radial-gradient(circle at 88% 8%, #e7f0dc 0, transparent 33%), #fffefa; box-shadow: 0 12px 30px rgba(25,56,45,.07); }
    .announcement-list__eyebrow { margin: 0 0 .35rem; color: #718072; font-size: .68rem; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
    .announcement-list__hero h1 { margin: 0; color: #19382d; font-family: 'Newsreader', Georgia, serif; font-size: clamp(1.7rem, 3vw, 2.3rem); font-weight: 700; }
    .announcement-list__hero p:last-child { margin: .45rem 0 0; color: #637368; font-size: .88rem; }
    .announcement-list__hero .btn { min-height: 42px; border-color: #19382d; border-radius: 9px; background: #19382d; font-weight: 750; }
    .announcement-list__year { display: flex; align-items: center; gap: .55rem; margin-bottom: 1rem; padding: .75rem 1rem; border: 1px solid #e1e8df; border-radius: 11px; background: #f8faf6; color: #627266; font-size: .77rem; }
    .announcement-list__year i { color: #477a57; }
    .announcement-list__year strong { margin-left: auto; color: #234634; }
    .announcement-list__table-wrap { overflow-x: auto; border: 1px solid #e1e7df; border-radius: 14px; background: #fffefa; box-shadow: 0 8px 22px rgba(25,56,45,.05); }
    .announcement-list table { min-width: 760px; }
    .announcement-list thead th { padding: .9rem 1rem; border-bottom-color: #e4e9e1; background: #f6f8f3; color: #778477; font-size: .68rem; letter-spacing: .07em; text-transform: uppercase; white-space: nowrap; }
    .announcement-list tbody td { padding: .9rem 1rem; border-color: #edf0ea; color: #526357; font-size: .8rem; }
    .announcement-list__title, .announcement-list__preview { display: block; }
    .announcement-list__title { color: #223b2e; font-size: .85rem; }
    .announcement-list__preview { max-width: 420px; margin-top: .25rem; color: #879186; font-size: .7rem; }
    .announcement-list__audience { display: inline-flex; padding: .32rem .55rem; border: 1px solid #dce8dc; border-radius: 999px; background: #f3f8f0; color: #3b6546; font-size: .68rem; font-weight: 750; white-space: nowrap; }
    .announcement-list__actions { display: inline-flex; justify-content: flex-end; gap: .4rem; }
    .announcement-list__empty { padding: 3rem 1rem !important; color: #758277 !important; text-align: center; }
    .announcement-list__empty i, .announcement-list__empty strong, .announcement-list__empty span { display: block; }
    .announcement-list__empty i { margin-bottom: .7rem; color: #76927c; font-size: 1.5rem; }
    .announcement-list__empty strong { color: #3b5142; }
    .announcement-list__empty span { margin-top: .25rem; font-size: .75rem; }
    @media (max-width: 620px) {
        .announcement-list__hero { align-items: stretch; flex-direction: column; padding: 1.15rem; }
        .announcement-list__hero .btn { width: 100%; }
        .announcement-list__year { align-items: flex-start; flex-wrap: wrap; }
        .announcement-list__year strong { width: 100%; margin-left: 1.3rem; }
    }
</style>
@endsection
