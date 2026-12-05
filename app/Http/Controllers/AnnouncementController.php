<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\AnnouncementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class AnnouncementController extends Controller
{
    public function index(AnnouncementService $announcements)
    {
        $academicYear = $announcements->activeAcademicYear();
        $records = $academicYear
            ? Announcement::with('attachments')
                ->where('academic_year_id', $academicYear->id)
                ->latest()
                ->get()
            : collect();

        return view('admin.announcements.index', [
            'announcements' => $records,
            'academicYear' => $academicYear,
        ]);
    }

    public function create(AnnouncementService $announcements)
    {
        return view('admin.announcements.create', [
            'academicYear' => $announcements->activeAcademicYear(),
            'audiences' => Announcement::AUDIENCES,
        ]);
    }

    public function store(Request $request, AnnouncementService $announcements)
    {
        $validated = $request->validate($this->rules());
        if (! $this->hasMessageContent($validated['content'])) {
            return back()->withInput()->withErrors([
                'content' => 'Enter a message before publishing.',
            ]);
        }

        $academicYear = $announcements->activeAcademicYear();

        if (! $academicYear) {
            return back()->withInput()->withErrors([
                'academic_year' => 'An active academic year is required before publishing announcements.',
            ]);
        }

        $data = collect($validated)->except('attachments')->all();
        $data['academic_year_id'] = $academicYear->id;
        $storedPaths = [];

        try {
            DB::transaction(function () use ($data, $request, &$storedPaths) {
                $announcement = Announcement::create($data);
                $this->storeAttachments($announcement, $request->file('attachments', []), $storedPaths);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);
            throw $exception;
        }

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement published successfully.');
    }

    public function edit(Announcement $announcement, AnnouncementService $announcements)
    {
        $academicYear = $announcements->activeAcademicYear();
        abort_unless($academicYear && (int) $announcement->academic_year_id === (int) $academicYear->id, 404);

        $announcement->load('attachments');

        return view('admin.announcements.edit', [
            'announcement' => $announcement,
            'academicYear' => $academicYear,
            'audiences' => Announcement::AUDIENCES,
        ]);
    }

    public function update(Request $request, Announcement $announcement, AnnouncementService $announcements)
    {
        $academicYear = $announcements->activeAcademicYear();
        abort_unless($academicYear && (int) $announcement->academic_year_id === (int) $academicYear->id, 404);

        $validated = $request->validate($this->rules(true));
        if (! $this->hasMessageContent($validated['content'])) {
            return back()->withInput()->withErrors([
                'content' => 'Enter a message before saving.',
            ]);
        }

        $data = collect($validated)->except(['attachments', 'remove_attachments', 'remove_legacy_attachment'])->all();
        $removeIds = $validated['remove_attachments'] ?? [];
        $removeLegacyAttachment = $request->boolean('remove_legacy_attachment');
        $storedPaths = [];
        $pathsToDelete = [];

        try {
            DB::transaction(function () use (
                $announcement,
                $data,
                $request,
                $removeIds,
                $removeLegacyAttachment,
                &$storedPaths,
                &$pathsToDelete
            ) {
                if ($removeLegacyAttachment && $announcement->attachment) {
                    $pathsToDelete[] = $announcement->attachment;
                    $data['attachment'] = null;
                }

                $announcement->update($data);

                if ($removeIds !== []) {
                    $removable = $announcement->attachments()->whereIn('id', $removeIds)->get();
                    foreach ($removable as $attachment) {
                        $pathsToDelete[] = $attachment->path;
                        $attachment->delete();
                    }
                }

                $this->storeAttachments($announcement, $request->file('attachments', []), $storedPaths);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);
            throw $exception;
        }

        Storage::disk('public')->delete($pathsToDelete);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->load('attachments');
        $pathsToDelete = $announcement->attachments->pluck('path')->all();

        if ($announcement->attachment) {
            $pathsToDelete[] = $announcement->attachment;
        }

        $announcement->delete();
        Storage::disk('public')->delete($pathsToDelete);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement deleted.');
    }

    public function markRead(Announcement $announcement, string $guard, AnnouncementService $announcements)
    {
        $context = $announcements->currentUserContext($guard);
        abort_unless($context, 401);

        $announcements->markAsRead($announcement, $context['guard'], $context['user']);

        return response()->json(['success' => true]);
    }

    private function rules(bool $updating = false): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'audience' => ['required', 'in:' . implode(',', array_keys(Announcement::AUDIENCES))],
            'content' => ['required', 'string'],
            'sender' => ['nullable', 'string', 'max:255'],
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => [
                'file',
                'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,txt',
                'max:10240',
            ],
            'remove_attachments' => [$updating ? 'sometimes' : 'prohibited', 'array'],
            'remove_attachments.*' => ['integer'],
            'remove_legacy_attachment' => [$updating ? 'sometimes' : 'prohibited', 'boolean'],
        ];
    }

    private function storeAttachments(Announcement $announcement, array $files, array &$storedPaths): void
    {
        foreach ($files as $file) {
            $path = $file->store('announcements', 'public');
            $storedPaths[] = $path;

            $announcement->attachments()->create([
                'path' => $path,
                'original_name' => Str::limit(basename($file->getClientOriginalName()), 255, ''),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }
    }

    private function hasMessageContent(string $content): bool
    {
        $plainText = html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plainText = str_replace("\xc2\xa0", ' ', $plainText);

        return trim($plainText) !== '';
    }
}
