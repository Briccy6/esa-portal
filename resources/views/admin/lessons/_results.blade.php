<section class="lesson-results-card">
    <header class="lesson-results-header">
        <div>
            <h2><i class="fas fa-list-check me-2" aria-hidden="true"></i>Lesson assignments</h2>
            <p>Assignments matching your selected filters</p>
        </div>
        <span class="lesson-results-count">{{ $lessonAssignments->total() }} total</span>
    </header>

    @if ($lessonAssignments->count() > 0)
        <div class="table-responsive">
            <table class="table lesson-table mb-0">
                <thead>
                    <tr>
                        <th scope="col">Lesson</th>
                        <th scope="col">Course</th>
                        <th scope="col">Branch</th>
                        <th scope="col">Teacher</th>
                        <th scope="col">Max marks</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lessonAssignments as $assignment)
                        <tr>
                            <td>
                                <div class="lesson-name">{{ $assignment->lesson->title ?? 'N/A' }}</div>
                                <small class="lesson-meta">
                                    <i class="fas fa-weight-hanging me-1" aria-hidden="true"></i>
                                    Weight: {{ $assignment->lesson->lesson_weight ?? 0 }}%
                                </small>
                            </td>
                            <td>
                                <span class="lesson-tag lesson-tag-course">
                                    {{ $assignment->course->course_name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="lesson-tag lesson-tag-branch">
                                    {{ $assignment->branch->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                @if ($assignment->teacher)
                                    <span class="lesson-teacher">
                                        <i class="fas fa-user-tie me-1" aria-hidden="true"></i>
                                        {{ $assignment->teacher->teacher_name }}
                                    </span>
                                @else
                                    <span class="lesson-unassigned">No teacher assigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="lesson-marks">
                                    {{ $assignment->lesson->max_test_marks ?? '0' }}/{{ $assignment->lesson->max_exam_marks ?? '0' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="lesson-actions">
                                    <a href="{{ route('admin.lessons.edit', $assignment->id) }}"
                                        class="btn btn-sm btn-outline-primary" title="Edit assignment"
                                        aria-label="Edit {{ $assignment->lesson->title ?? 'lesson assignment' }}">
                                        <i class="fas fa-pen" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('admin.lessons.destroy', $assignment->id) }}"
                                        method="POST" onsubmit="return confirm('Delete this assignment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            title="Delete assignment"
                                            aria-label="Delete {{ $assignment->lesson->title ?? 'lesson assignment' }}">
                                            <i class="fas fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <footer class="lesson-pagination">
            <span class="lesson-pagination-summary">
                Showing {{ $lessonAssignments->firstItem() }}–{{ $lessonAssignments->lastItem() }}
                of {{ $lessonAssignments->total() }} assignments
            </span>
            {{ $lessonAssignments->links('pagination::bootstrap-5') }}
        </footer>
    @else
        <div class="lesson-empty-state">
            <span class="lesson-empty-icon"><i class="fas fa-book-open" aria-hidden="true"></i></span>
            <h3>No lesson assignments found</h3>
            <p>Try changing your filters or add a new lesson assignment.</p>
            <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2" aria-hidden="true"></i>Add lesson assignment
            </a>
        </div>
    @endif
</section>
