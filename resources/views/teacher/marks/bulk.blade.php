@extends('teacher.layout')

@section('title', 'Bulk Mark Management')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Bulk Mark Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('teacher.marks.index') }}">Marks</a></li>
                        <li class="breadcrumb-item active">Bulk Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-excel mr-2"></i>
                        Download Template & Upload Marks
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Download Template Section -->
                        <div class="col-md-6">
                            <h4>Download Student Template</h4>
                            <p class="text-muted">Download an Excel template with student list for a lesson, fill in marks, and upload.</p>
                            
                            <form action="{{ route('teacher.marks.download-template') }}" method="GET" class="mb-4">
                                @csrf
                                <div class="form-group">
                                    <label for="branch_id">Branch</label>
                                    <select class="form-control" id="branch_id" name="branch_id" required onchange="loadLessons()">
                                        <option value="">Select branch</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="lesson_id">Lesson</label>
                                    <select class="form-control" id="lesson_id" name="lesson_id" required>
                                        <option value="">Select branch first</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="term_id">Term</label>
                                    <select class="form-control" id="term_id" name="term_id" required>
                                        <option value="">Select term</option>
                                        @foreach($terms as $term)
                                            <option value="{{ $term->id }}">{{ $term->name }} - {{ $term->academicYear->year ?? '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-download mr-2"></i>Download Template
                                </button>
                            </form>
                        </div>

                        <!-- Upload Marks Section -->
                        <div class="col-md-6">
                            <h4>Upload Filled Template</h4>
                            <p class="text-muted">Upload the filled Excel template to record marks for students.</p>
                            
                            <form action="{{ route('teacher.marks.upload-bulk-marks') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="file">Excel File</label>
                                    <input type="file" class="form-control-file" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                                    <small class="form-text text-muted">Upload the filled template file</small>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload mr-2"></i>Upload Marks
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-2"></i>
                        Instructions
                    </h3>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Select a <strong>Branch</strong> where you have lesson assignments</li>
                        <li>Select a <strong>Lesson</strong> from your assigned lessons in that branch</li>
                        <li>Select the <strong>Term</strong> for which you want to record marks</li>
                        <li>Click <strong>Download Template</strong> to get an Excel file with student list</li>
                        <li>The template includes all students in all courses that have this lesson in the selected branch</li>
                        <li>Fill in the <strong>Mark Value</strong> column with the student's mark</li>
                        <li>Fill in the <strong>Assessment Type</strong> (test, exam, or assignment)</li>
                        <li>For tests, fill in the <strong>Marks Out Of</strong> column</li>
                        <li>Save the Excel file and upload it using the form on the right</li>
                        <li>The system will automatically create marks for each student in their respective course</li>
                    </ol>
                    <div class="alert alert-info mt-3">
                        <strong>Note:</strong> Students in different courses but with the same lesson will have their marks recorded separately. The system distinguishes by course_id.
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function loadLessons() {
    const branchId = document.getElementById('branch_id').value;
    const lessonSelect = document.getElementById('lesson_id');
    
    lessonSelect.innerHTML = '<option value="">Loading...</option>';
    
    if (!branchId) {
        lessonSelect.innerHTML = '<option value="">Select branch first</option>';
        return;
    }
    
    fetch(`/teacher/marks/get-lessons-for-branch?branch_id=${branchId}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.lessons) {
            lessonSelect.innerHTML = '<option value="">Select lesson</option>';
            data.lessons.forEach(lesson => {
                const option = document.createElement('option');
                option.value = lesson.id;
                option.textContent = lesson.title;
                lessonSelect.appendChild(option);
            });
        } else {
            lessonSelect.innerHTML = '<option value="">No lessons found</option>';
        }
    })
    .catch(error => {
        console.error('Error loading lessons:', error);
        lessonSelect.innerHTML = '<option value="">Error loading lessons</option>';
    });
}
</script>
@endsection
