@php
    $editing = isset($announcement);
    $audienceValue = old('audience', $announcement->audience ?? 'all');
@endphp

<section class="announcement-editor">
    <header class="announcement-editor__hero">
        <div class="announcement-editor__icon"><i class="fas fa-bullhorn" aria-hidden="true"></i></div>
        <div>
            <p class="announcement-editor__eyebrow">Communication / {{ $editing ? 'Edit' : 'Compose' }}</p>
            <h1>{{ $editing ? 'Refine the announcement' : 'Create an announcement' }}</h1>
            <p>Write for a specific community. The announcement will be visible only during the active academic year.</p>
        </div>
    </header>

    @if(! $academicYear)
        <div class="alert alert-warning" role="alert">
            No active academic year is set. Create or activate an academic year before publishing an announcement.
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Review the form before continuing.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $editing ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
          method="POST" enctype="multipart/form-data" id="announcementForm" class="announcement-editor__form">
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="announcement-editor__grid">
            <div class="announcement-editor__main">
                <label class="announcement-editor__label" for="title">Announcement title</label>
                <input id="title" name="title" class="form-control form-control-lg" maxlength="255"
                       value="{{ old('title', $announcement->title ?? '') }}" required>

                <label class="announcement-editor__label mt-4" for="content">Message</label>
                <textarea id="content" name="content" class="form-control" rows="12" required>{{ old('content', $announcement->content ?? '') }}</textarea>
                <p class="announcement-editor__hint">Use the editor to format the message. Keep the key information easy to scan on a phone.</p>
                <p class="announcement-editor__error" id="editorError" role="alert" hidden></p>
                <input type="hidden" name="content_valid" id="content_valid" value="0">
            </div>

            <aside class="announcement-editor__aside">
                <div class="announcement-editor__panel">
                    <h2>Delivery</h2>
                    <label class="announcement-editor__label" for="audience">Audience</label>
                    <select id="audience" name="audience" class="form-select" required>
                        @foreach($audiences as $value => $label)
                            <option value="{{ $value }}" @selected($audienceValue === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="announcement-editor__hint">DOS and Accountant are separate audiences. “All staff” reaches both and other staff roles.</p>

                    <label class="announcement-editor__label mt-3" for="academic-year">Academic year</label>
                    <div class="announcement-editor__year" id="academic-year">
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                        <span>{{ $academicYear->year ?? 'Unavailable' }}</span>
                        <small>Active year</small>
                    </div>

                    <label class="announcement-editor__label mt-3" for="sender">Sender name</label>
                    <input id="sender" name="sender" class="form-control"
                           value="{{ old('sender', $announcement->sender ?? '') }}" maxlength="255"
                           placeholder="Optional">
                </div>

                <div class="announcement-editor__panel">
                    <h2>Attachments</h2>
                    <label class="announcement-editor__label" for="attachments">Images and documents</label>
                    <input id="attachments" name="attachments[]" type="file" class="form-control"
                           accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt"
                           multiple>
                    <p class="announcement-editor__hint">Up to 10 files, 10 MB each. Supported: images, PDF, Office documents, and text files.</p>

                    @if($editing)
                        @if($announcement->attachment)
                            <label class="announcement-editor__attachment">
                                <span>
                                    <i class="fas fa-paperclip" aria-hidden="true"></i>
                                    Existing attachment
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($announcement->attachment) }}" target="_blank" rel="noopener">
                                        {{ basename($announcement->attachment) }}
                                    </a>
                                </span>
                                <input type="checkbox" name="remove_legacy_attachment" value="1">
                                <small>Remove</small>
                            </label>
                        @endif

                        @foreach($announcement->attachments as $attachment)
                            <label class="announcement-editor__attachment">
                                <span>
                                    <i class="fas fa-paperclip" aria-hidden="true"></i>
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($attachment->path) }}" target="_blank" rel="noopener">
                                        {{ $attachment->original_name }}
                                    </a>
                                </span>
                                <input type="checkbox" name="remove_attachments[]" value="{{ $attachment->id }}">
                                <small>Remove</small>
                            </label>
                        @endforeach
                    @endif
                </div>
            </aside>
        </div>

        <footer class="announcement-editor__footer">
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary" @disabled(! $academicYear)>
                <i class="fas {{ $editing ? 'fa-save' : 'fa-paper-plane' }} me-2" aria-hidden="true"></i>
                {{ $editing ? 'Save changes' : 'Publish announcement' }}
            </button>
        </footer>
    </form>
</section>

<style>
    .announcement-editor { max-width: 1180px; margin: 0 auto; color: #17352b; }
    .announcement-editor__hero { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.4rem; padding: 1.5rem; border: 1px solid #dfe8df; border-radius: 18px; background: radial-gradient(circle at 88% 8%, #e7f0dc 0, transparent 33%), #fffefa; box-shadow: 0 12px 30px rgba(25,56,45,.07); }
    .announcement-editor__icon { display: grid; width: 48px; height: 48px; flex: 0 0 48px; place-items: center; border-radius: 14px; background: #19382d; color: #f0d18b; font-size: 1.15rem; }
    .announcement-editor__eyebrow { margin: 0 0 .3rem; color: #708171; font-size: .68rem; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
    .announcement-editor__hero h1 { margin: 0; color: #19382d; font-family: 'Newsreader', Georgia, serif; font-size: clamp(1.45rem, 3vw, 2rem); font-weight: 700; }
    .announcement-editor__hero p:last-child { max-width: 680px; margin: .45rem 0 0; color: #637368; font-size: .88rem; }
    .announcement-editor__form { padding: clamp(1rem, 2.4vw, 1.8rem); border: 1px solid #e1e7df; border-radius: 18px; background: #fffefa; box-shadow: 0 10px 24px rgba(25,56,45,.05); }
    .announcement-editor__grid { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(270px, .8fr); gap: 1.5rem; }
    .announcement-editor__main, .announcement-editor__aside { min-width: 0; }
    .announcement-editor__label { display: block; margin-bottom: .45rem; color: #33493b; font-size: .78rem; font-weight: 800; }
    .announcement-editor .form-control, .announcement-editor .form-select { min-height: 44px; border-color: #dce5dc; border-radius: 9px; color: #27392e; }
    .announcement-editor .form-control:focus, .announcement-editor .form-select:focus { border-color: #6f9a74; box-shadow: 0 0 0 3px rgba(71,122,87,.12); }
    .announcement-editor__hint { margin: .45rem 0 0; color: #778477; font-size: .72rem; line-height: 1.5; }
    .announcement-editor__panel { padding: 1rem; border: 1px solid #e5e9e2; border-radius: 13px; background: #f8faf6; }
    .announcement-editor__panel + .announcement-editor__panel { margin-top: 1rem; }
    .announcement-editor__panel h2 { margin: 0 0 .95rem; color: #19382d; font-size: .9rem; font-weight: 800; }
    .announcement-editor__year { display: flex; align-items: center; gap: .55rem; min-height: 44px; padding: .6rem .75rem; border: 1px solid #dce5dc; border-radius: 9px; background: #fff; color: #284635; font-size: .83rem; font-weight: 800; }
    .announcement-editor__year i { color: #477a57; }
    .announcement-editor__year small { margin-left: auto; color: #748477; font-size: .64rem; font-weight: 700; text-transform: uppercase; }
    .announcement-editor__attachment { display: flex; align-items: center; gap: .55rem; margin-top: .65rem; padding: .6rem .65rem; border: 1px solid #e3e8e1; border-radius: 9px; background: white; font-size: .72rem; }
    .announcement-editor__attachment span { min-width: 0; flex: 1; overflow-wrap: anywhere; color: #607066; }
    .announcement-editor__attachment i { margin-right: .25rem; color: #477a57; }
    .announcement-editor__attachment a { color: #275b43; font-weight: 700; }
    .announcement-editor__attachment small { color: #778477; white-space: nowrap; }
    .announcement-editor__attachment input { flex: 0 0 auto; }
    .announcement-editor__footer { display: flex; justify-content: flex-end; gap: .65rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e6ebe4; }
    .announcement-editor__footer .btn { min-height: 42px; border-radius: 9px; padding: .65rem 1rem; font-weight: 750; }
    .announcement-editor__footer .btn-primary { border-color: #19382d; background: #19382d; }
    .announcement-editor__error { margin: .65rem 0 0; color: #b42318; font-size: .8rem; }
    .ck-editor__editable { min-height: 280px; }
    .ck-editor { max-width: 100%; }
    @media (max-width: 820px) { .announcement-editor__grid { grid-template-columns: minmax(0, 1fr); } }
    @media (max-width: 575px) {
        .announcement-editor__hero { padding: 1rem; }
        .announcement-editor__icon { width: 40px; height: 40px; flex-basis: 40px; }
        .announcement-editor__footer { flex-direction: column-reverse; }
        .announcement-editor__footer .btn { width: 100%; }
        .ck-editor__editable { min-height: 220px; }
    }
</style>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.getElementById('content');
    const form = document.getElementById('announcementForm');
    const error = document.getElementById('editorError');
    const contentValid = document.getElementById('content_valid');
    if (!textarea || !form) return;

    let editor = null;
    let ready = false;

    if (typeof ClassicEditor !== 'undefined') {
        ClassicEditor.create(textarea, {
            toolbar: [
                'heading', '|', 'bold', 'italic', 'link',
                'bulletedList', 'numberedList', '|',
                'blockQuote', 'insertTable', '|', 'undo', 'redo'
            ],
            table: { contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'] }
        }).then(function (instance) {
            editor = instance;
            ready = true;
            // Remove required attribute from textarea since CKEditor replaces it
            textarea.removeAttribute('required');
        }).catch(function (initError) {
            console.error('Announcement editor failed to initialize:', initError);
            error.textContent = 'The rich-text editor could not be loaded. Refresh the page or contact support before publishing.';
            error.hidden = false;
        });
    }

    form.addEventListener('submit', function (event) {
        if (!ready || !editor) {
            event.preventDefault();
            error.textContent = 'The rich-text editor is still loading. Please wait and try again.';
            error.hidden = false;
            return;
        }

        const html = editor.getData();
        const plainText = html.replace(/<[^>]*>/g, '').replace(/&nbsp;|&#160;/g, ' ').trim();
        if (!plainText) {
            event.preventDefault();
            error.textContent = 'Enter a message before publishing.';
            error.hidden = false;
            editor.editing.view.focus();
            return;
        }

        textarea.value = html;
        if (contentValid) {
            contentValid.value = '1';
        }
        error.hidden = true;
    });
});
</script>
