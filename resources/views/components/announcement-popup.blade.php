@php
    $announcementService = app(\App\Services\AnnouncementService::class);
    $announcementPopupContext = $announcementPopupContext ?? $announcementService->currentUserContext();
    $announcementPopupItems = $announcementPopupItems ?? (
        $announcementPopupContext
            ? $announcementService->unreadFor($announcementPopupContext['guard'], $announcementPopupContext['user'])
            : collect()
    );
@endphp

@if($announcementPopupItems->isNotEmpty())
    <button type="button" class="announcement-launcher" id="announcementLauncher" aria-haspopup="dialog">
        <span class="announcement-launcher__icon"><i class="fas fa-bullhorn" aria-hidden="true"></i></span>
        <span>Announcements</span>
        <strong id="announcementUnreadCount">{{ $announcementPopupItems->count() }}</strong>
    </button>

    <div class="announcement-overlay" id="announcementOverlay" hidden aria-hidden="true">
        <section class="announcement-dialog" role="dialog" aria-modal="true" aria-labelledby="announcementDialogTitle" tabindex="-1">
            <header class="announcement-dialog__header">
                <div class="announcement-dialog__mark"><i class="fas fa-bullhorn" aria-hidden="true"></i></div>
                <div class="announcement-dialog__heading">
                    <span class="announcement-dialog__eyebrow">School notice desk</span>
                    <h2 id="announcementDialogTitle">You have an update</h2>
                    <p>These announcements are for your role and this academic year.</p>
                </div>
                <button type="button" class="announcement-dialog__close" id="announcementClose" aria-label="Close announcements">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </header>

            <div class="announcement-dialog__body" id="announcementCards">
                @foreach($announcementPopupItems as $announcement)
                    <article class="announcement-card" data-announcement-card>
                        <div class="announcement-card__topline">
                            <span class="announcement-card__date">{{ $announcement->created_at?->format('d M Y') }}</span>
                            @if($announcement->sender)
                                <span class="announcement-card__sender">From {{ $announcement->sender }}</span>
                            @endif
                        </div>
                        <h3>{{ $announcement->title }}</h3>
                        <div class="announcement-card__content">{!! $announcement->content !!}</div>

                        @if($announcement->attachment || $announcement->attachments->isNotEmpty())
                            <div class="announcement-card__files">
                                @if($announcement->attachment)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($announcement->attachment) }}"
                                       target="_blank" rel="noopener">
                                        <i class="fas fa-paperclip" aria-hidden="true"></i>{{ basename($announcement->attachment) }}
                                    </a>
                                @endif
                                @foreach($announcement->attachments as $attachment)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($attachment->path) }}"
                                       target="_blank" rel="noopener">
                                        <i class="fas fa-paperclip" aria-hidden="true"></i>{{ $attachment->original_name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <p class="announcement-card__error" data-announcement-error role="alert" hidden></p>
                        <button type="button" class="announcement-card__read"
                                data-announcement-read
                                data-url="{{ route('announcements.read', ['announcement' => $announcement->id, 'guard' => $announcementPopupContext['guard']]) }}">
                            <i class="fas fa-check" aria-hidden="true"></i>Mark as read
                        </button>
                    </article>
                @endforeach
            </div>

            <footer class="announcement-dialog__footer">
                <span>Mark each notice as read to clear it from your updates.</span>
                <button type="button" class="announcement-dialog__later" id="announcementLater">Read later</button>
            </footer>
        </section>
    </div>

    <style>
        .announcement-launcher { position: fixed; right: 22px; bottom: 22px; z-index: 1090; display: inline-flex; align-items: center; gap: .6rem; min-height: 48px; padding: .55rem .85rem .55rem .6rem; border: 1px solid #d5e0d4; border-radius: 999px; background: #19382d; color: #fff; box-shadow: 0 12px 32px rgba(20,46,35,.24); font: 700 .76rem/1 'DM Sans', sans-serif; transition: transform .2s ease, box-shadow .2s ease; }
        .announcement-launcher:hover { transform: translateY(-2px); box-shadow: 0 16px 38px rgba(20,46,35,.3); }
        .announcement-launcher__icon { display: grid; width: 31px; height: 31px; place-items: center; border-radius: 50%; background: rgba(255,255,255,.12); color: #f0d18b; }
        .announcement-launcher strong { display: grid; min-width: 24px; height: 24px; place-items: center; padding: 0 .35rem; border-radius: 999px; background: #f0d18b; color: #19382d; font-size: .68rem; }
        .announcement-overlay { position: fixed; inset: 0; z-index: 1100; display: grid; place-items: center; padding: 1rem; background: rgba(13,25,20,.62); backdrop-filter: blur(7px); opacity: 0; transition: opacity .22s ease; }
        .announcement-overlay[hidden] { display: none; }
        .announcement-overlay.is-visible { opacity: 1; }
        .announcement-dialog { display: flex; width: min(680px, 100%); max-height: min(86vh, 820px); flex-direction: column; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 20px; background: #fffefa; box-shadow: 0 30px 90px rgba(0,0,0,.3); transform: translateY(14px) scale(.985); transition: transform .3s cubic-bezier(.2,.8,.2,1); }
        .announcement-overlay.is-visible .announcement-dialog { transform: translateY(0) scale(1); }
        .announcement-dialog__header { display: flex; align-items: flex-start; gap: .9rem; padding: 1.25rem 1.4rem; background: linear-gradient(118deg, #19382d, #28513d); color: #fff; }
        .announcement-dialog__mark { display: grid; width: 42px; height: 42px; flex: 0 0 42px; place-items: center; border: 1px solid rgba(255,255,255,.2); border-radius: 13px; background: rgba(255,255,255,.1); color: #f0d18b; }
        .announcement-dialog__heading { min-width: 0; flex: 1; }
        .announcement-dialog__eyebrow { color: #e7cc8b; font-size: .62rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
        .announcement-dialog__heading h2 { margin: .2rem 0 0; color: #fff; font: 700 1.3rem/1.2 'Newsreader', Georgia, serif; }
        .announcement-dialog__heading p { margin: .35rem 0 0; color: rgba(255,255,255,.72); font-size: .72rem; }
        .announcement-dialog__close, .announcement-dialog__later { display: grid; width: 34px; height: 34px; flex: 0 0 34px; place-items: center; border: 1px solid rgba(255,255,255,.22); border-radius: 10px; background: rgba(255,255,255,.08); color: #fff; }
        .announcement-dialog__body { display: grid; gap: .75rem; overflow-y: auto; padding: 1rem; background: #f6f7f2; }
        .announcement-card { padding: 1rem; border: 1px solid #e1e7de; border-left: 3px solid #bd9454; border-radius: 13px; background: #fff; box-shadow: 0 4px 12px rgba(26,48,35,.04); animation: announcement-rise .35s ease both; }
        .announcement-card:nth-child(2) { animation-delay: .06s; }
        .announcement-card:nth-child(3) { animation-delay: .12s; }
        .announcement-card__topline { display: flex; flex-wrap: wrap; gap: .4rem .8rem; color: #819082; font-size: .66rem; }
        .announcement-card__sender { color: #526b58; font-weight: 700; }
        .announcement-card h3 { margin: .35rem 0 .6rem; color: #1d382b; font: 700 1.12rem/1.25 'Newsreader', Georgia, serif; }
        .announcement-card__content { color: #4f5f53; font-size: .78rem; line-height: 1.65; overflow-wrap: anywhere; }
        .announcement-card__content img, .announcement-card__content table { max-width: 100%; }
        .announcement-card__content table { display: block; overflow-x: auto; }
        .announcement-card__files { display: flex; flex-wrap: wrap; gap: .45rem; margin-top: .8rem; }
        .announcement-card__files a { display: inline-flex; align-items: center; gap: .35rem; max-width: 100%; padding: .4rem .55rem; border: 1px solid #e0e8de; border-radius: 8px; background: #f8faf6; color: #315d40; font-size: .68rem; font-weight: 700; overflow-wrap: anywhere; text-decoration: none; }
        .announcement-card__read { display: inline-flex; align-items: center; gap: .4rem; min-height: 36px; margin-top: .9rem; padding: .5rem .75rem; border: 0; border-radius: 8px; background: #19382d; color: #fff; font: 750 .7rem/1 'DM Sans', sans-serif; }
        .announcement-card__read:disabled { cursor: wait; opacity: .65; }
        .announcement-card__error { margin: .65rem 0 0; color: #b42318; font-size: .72rem; }
        .announcement-dialog__footer { display: flex; align-items: center; justify-content: space-between; gap: .8rem; padding: .75rem 1rem; border-top: 1px solid #e7ebe4; color: #7d897e; font-size: .67rem; }
        .announcement-dialog__later { width: auto; height: auto; min-height: 34px; padding: .45rem .7rem; border-color: #dce4da; background: #fff; color: #526554; font: 750 .68rem/1 'DM Sans', sans-serif; }
        body.announcement-dialog-open { overflow: hidden; }
        @keyframes announcement-rise { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 575px) {
            .announcement-launcher { right: 12px; bottom: 12px; }
            .announcement-dialog { max-height: 92vh; border-radius: 16px; }
            .announcement-dialog__header { padding: 1rem; }
            .announcement-dialog__body { padding: .75rem; }
            .announcement-card { padding: .8rem; }
            .announcement-dialog__footer { align-items: flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            .announcement-launcher, .announcement-dialog, .announcement-overlay, .announcement-card { animation: none; transition: none; }
        }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.getElementById('announcementOverlay');
        const launcher = document.getElementById('announcementLauncher');
        const dialog = overlay ? overlay.querySelector('[role="dialog"]') : null;
        const closeButtons = [
            document.getElementById('announcementClose'),
            document.getElementById('announcementLater')
        ];
        if (!overlay || !launcher || !dialog) return;

        function openAnnouncements() {
            overlay.hidden = false;
            overlay.setAttribute('aria-hidden', 'false');
            document.body.classList.add('announcement-dialog-open');
            requestAnimationFrame(function () {
                overlay.classList.add('is-visible');
                dialog.focus();
            });
        }

        function closeAnnouncements() {
            overlay.classList.remove('is-visible');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('announcement-dialog-open');
            window.setTimeout(function () { overlay.hidden = true; }, 240);
            launcher.focus();
        }

        closeButtons.forEach(function (button) {
            if (button) button.addEventListener('click', closeAnnouncements);
        });
        launcher.addEventListener('click', openAnnouncements);
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) closeAnnouncements();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !overlay.hidden) closeAnnouncements();
        });

        overlay.querySelectorAll('[data-announcement-read]').forEach(function (button) {
            button.addEventListener('click', async function () {
                const card = button.closest('[data-announcement-card]');
                const error = card.querySelector('[data-announcement-error]');
                button.disabled = true;
                error.hidden = true;

                try {
                    const response = await fetch(button.dataset.url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });
                    if (!response.ok) throw new Error('The announcement could not be marked as read. Please try again.');

                    card.remove();
                    const remaining = overlay.querySelectorAll('[data-announcement-card]').length;
                    const count = document.getElementById('announcementUnreadCount');
                    if (count) count.textContent = remaining;
                    if (remaining === 0) {
                        closeAnnouncements();
                        launcher.remove();
                    }
                } catch (requestError) {
                    error.textContent = requestError.message || 'The announcement could not be marked as read. Please try again.';
                    error.hidden = false;
                    button.disabled = false;
                }
            });
        });

        window.setTimeout(openAnnouncements, 450);
    });
    </script>
@endif
