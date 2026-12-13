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
                                    <select class="form-control" id="branch_id" name="branch_id" required onchange="loadCoursesAndLessons()">
                                        <option value="">Select branch</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="course_id">Course(s)</label>
                                    <select class="form-control" id="course_id" name="course_id[]" multiple required onchange="loadLessons()">
                                        <option value="">Select branch first</option>
                                    </select>
                                    <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple courses</small>
                                </div>
                                <div class="form-group" id="lessonField">
                                    <label for="lesson_id">Lesson(s)</label>
                                    <select class="form-control" id="lesson_id" name="lesson_id[]" multiple required>
                                        <option value="">Select course first</option>
                                    </select>
                                    <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple lessons</small>
                                </div>
                                <div class="form-group" id="moduleField" style="display: none;">
                                    <label for="module_id">Module(s)</label>
                                    <select class="form-control" id="module_id" name="module_id[]" multiple required>
                                        <option value="">Select course first</option>
                                    </select>
                                    <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple modules</small>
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
                                <div class="form-group">
                                    <label for="assessment_type">Assessment Type</label>
                                    <select class="form-control" id="assessment_type" name="assessment_type" required onchange="toggleAssessmentFields()">
                                        <option value="">Select type</option>
                                        <option value="test">Test</option>
                                        <option value="exam">Exam</option>
                                    </select>
                                </div>
                                <div class="form-group" id="testFields" style="display: none;">
                                    <label for="marks_out_of">Marks Out Of</label>
                                    <input type="number" class="form-control" id="marks_out_of" name="marks_out_of" min="1" placeholder="e.g. 20">
                                </div>
                                <div class="form-group" id="testDateField" style="display: none;">
                                    <label for="test_date">Test Date</label>
                                    <input type="date" class="form-control" id="test_date" name="test_date">
                                </div>
                                <div class="form-group" id="examNameField" style="display: none;">
                                    <label for="exam_name">Exam Name</label>
                                    <input type="text" class="form-control" id="exam_name" name="exam_name" placeholder="e.g. Midterm Exam, Final Exam">
                                    <small class="form-text text-muted">Enter a name for this exam (e.g., Midterm Exam, Final Exam)</small>
                                </div>
                                <div class="form-group" id="examIdField" style="display: none;">
                                    <label for="exam_id">Select Existing Exam (Optional)</label>
                                    <select class="form-control" id="exam_id" name="exam_id">
                                        <option value="">-- Optional: Select Existing Exam --</option>
                                    </select>
                                    <small class="form-text text-muted">Or enter a new exam name above</small>
                                </div>
                                <div class="form-group" id="examDateField" style="display: none;">
                                    <label for="exam_date">Exam Date</label>
                                    <input type="date" class="form-control" id="exam_date" name="exam_date">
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
                        <li>Select one or more <strong>Courses</strong> from the available courses in that branch (hold Ctrl/Cmd to select multiple)</li>
                        <li>Select one or more <strong>Lessons</strong> from your assigned lessons (hold Ctrl/Cmd to select multiple)</li>
                        <li>Select the <strong>Term</strong> for which you want to record marks</li>
                        <li>Select the <strong>Assessment Type</strong> (Test or Exam)</li>
                        <li>For tests, enter the <strong>Marks Out Of</strong> and <strong>Test Date</strong></li>
                        <li>For exams, optionally select an <strong>Exam</strong> and enter the <strong>Exam Date</strong></li>
                        <li>Click <strong>Download Template</strong> to get a CSV file with student list from all selected courses/lessons</li>
                        <li>Fill in the <strong>Mark</strong> column with the student's mark for each course</li>
                        <li>Save the CSV file and upload it using the form on the right</li>
                        <li>The system will automatically create marks for each student in their respective course</li>
                    </ol>
                    <div class="alert alert-info mt-3">
                        <strong>Note:</strong> When selecting multiple courses, the template will include students from all selected courses. The CSV includes a Course column to identify which course each student belongs to.
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
let isRtbCourse = false;

function loadCoursesAndLessons() {
    const branchId = document.getElementById('branch_id').value;
    const courseSelect = document.getElementById('course_id');
    const lessonSelect = document.getElementById('lesson_id');
    const moduleSelect = document.getElementById('module_id');

    courseSelect.innerHTML = '<option value="">Select course</option>';
    lessonSelect.innerHTML = '<option value="">Select course first</option>';
    moduleSelect.innerHTML = '<option value="">Select course first</option>';

    if (!branchId) {
        return;
    }

    fetch(`/api/teacher/branch/${branchId}/courses`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (Array.isArray(data) && data.length > 0) {
            data.forEach(course => {
                const option = document.createElement('option');
                option.value = course.id;
                option.textContent = course.course_name + ' (' + course.course_code + ')';
                option.dataset.courseType = course.course_type || '';
                courseSelect.appendChild(option);
            });
        } else {
            courseSelect.innerHTML = '<option value="">No courses found</option>';
        }
    })
    .catch(error => {
        console.error('Error loading courses:', error);
        courseSelect.innerHTML = '<option value="">Error loading courses</option>';
    });
}

function onCourseChange() {
    const courseSelect = document.getElementById('course_id');
    const selectedOptions = Array.from(courseSelect.selectedOptions);
    
    // Check if any selected course is RTB
    isRtbCourse = selectedOptions.some(option => {
        const courseType = option.dataset.courseType || '';
        return courseType.toLowerCase() === 'rtb' || courseType.toLowerCase() === 'trade';
    });

    // Reset lesson and module selects
    document.getElementById('lesson_id').innerHTML = '<option value="">Select assessment type first</option>';
    document.getElementById('module_id').innerHTML = '<option value="">Select assessment type first</option>';

    // Update field visibility based on assessment type
    toggleAssessmentFields();
}

function loadLessons() {
    const branchId = document.getElementById('branch_id').value;
    const courseSelect = document.getElementById('course_id');
    const lessonSelect = document.getElementById('lesson_id');
    const selectedCourseIds = Array.from(courseSelect.selectedOptions).map(option => option.value);

    lessonSelect.innerHTML = '<option value="">Loading...</option>';

    if (!branchId || selectedCourseIds.length === 0) {
        lessonSelect.innerHTML = '<option value="">Select course first</option>';
        return;
    }

    // Load lessons for all selected courses
    const lessonsPromises = selectedCourseIds.map(courseId => {
        return fetch(`/api/teacher/branch/${branchId}/course/${courseId}/lessons`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(response => response.json());
    });

    Promise.all(lessonsPromises)
        .then(results => {
            const allLessons = [];
            results.forEach(data => {
                if (Array.isArray(data)) {
                    allLessons.push(...data);
                }
            });

            // Remove duplicates
            const uniqueLessons = [...new Map(allLessons.map(lesson => [lesson.id, lesson])).values()];

            if (uniqueLessons.length > 0) {
                lessonSelect.innerHTML = '<option value="">Select lesson</option>';
                uniqueLessons.forEach(lesson => {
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

function loadModules() {
    const courseSelect = document.getElementById('course_id');
    const moduleSelect = document.getElementById('module_id');
    const selectedCourseIds = Array.from(courseSelect.selectedOptions).map(option => option.value);

    moduleSelect.innerHTML = '<option value="">Loading...</option>';

    if (selectedCourseIds.length === 0) {
        moduleSelect.innerHTML = '<option value="">Select course first</option>';
        return;
    }

    // Load modules for all selected courses
    const modulesPromises = selectedCourseIds.map(courseId => {
        return fetch(`/teacher/marks/get-modules-for-course?course_id=${courseId}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(response => response.json());
    });

    Promise.all(modulesPromises)
        .then(results => {
            const allModules = [];
            results.forEach(data => {
                if (data.success && data.modules) {
                    allModules.push(...data.modules);
                }
            });

            // Remove duplicates
            const uniqueModules = [...new Map(allModules.map(module => [module.id, module])).values()];

            if (uniqueModules.length > 0) {
                moduleSelect.innerHTML = '<option value="">Select module</option>';
                uniqueModules.forEach(module => {
                    const option = document.createElement('option');
                    option.value = module.id;
                    option.textContent = module.name;
                    moduleSelect.appendChild(option);
                });
            } else {
                moduleSelect.innerHTML = '<option value="">No modules found</option>';
            }
        })
        .catch(error => {
            console.error('Error loading modules:', error);
            moduleSelect.innerHTML = '<option value="">Error loading modules</option>';
        });
}

function toggleAssessmentFields() {
    const assessmentType = document.getElementById('assessment_type').value;
    const testFields = document.getElementById('testFields');
    const testDateField = document.getElementById('testDateField');
    const examNameField = document.getElementById('examNameField');
    const examIdField = document.getElementById('examIdField');
    const examDateField = document.getElementById('examDateField');
    const lessonField = document.getElementById('lessonField');
    const moduleField = document.getElementById('moduleField');

    if (assessmentType === 'test') {
        testFields.style.display = 'block';
        testDateField.style.display = 'block';
        examNameField.style.display = 'none';
        examIdField.style.display = 'none';
        examDateField.style.display = 'none';
        lessonField.style.display = 'block';
        moduleField.style.display = 'none';
        document.getElementById('marks_out_of').required = true;
        document.getElementById('test_date').required = true;
        document.getElementById('exam_name').required = false;
        document.getElementById('exam_id').required = false;
        document.getElementById('exam_date').required = false;
        document.getElementById('lesson_id').required = true;
        document.getElementById('module_id').required = false;
        loadLessons();
    } else if (assessmentType === 'exam') {
        testFields.style.display = 'none';
        testDateField.style.display = 'none';
        examNameField.style.display = 'block';
        examIdField.style.display = 'block';
        examDateField.style.display = 'block';

        // Show modules for RTB courses, lessons for regular courses
        if (isRtbCourse) {
            lessonField.style.display = 'none';
            moduleField.style.display = 'block';
            document.getElementById('lesson_id').required = false;
            document.getElementById('module_id').required = true;
            loadModules();
        } else {
            lessonField.style.display = 'block';
            moduleField.style.display = 'none';
            document.getElementById('lesson_id').required = true;
            document.getElementById('module_id').required = false;
            loadLessons();
        }

        document.getElementById('marks_out_of').required = false;
        document.getElementById('test_date').required = false;
        document.getElementById('exam_name').required = false;
        document.getElementById('exam_id').required = false;
        document.getElementById('exam_date').required = false;
    } else {
        testFields.style.display = 'none';
        testDateField.style.display = 'none';
        examNameField.style.display = 'none';
        examIdField.style.display = 'none';
        examDateField.style.display = 'none';
        lessonField.style.display = 'block';
        moduleField.style.display = 'none';
        document.getElementById('marks_out_of').required = false;
        document.getElementById('test_date').required = false;
        document.getElementById('exam_name').required = false;
        document.getElementById('exam_id').required = false;
        document.getElementById('exam_date').required = false;
        document.getElementById('lesson_id').required = false;
        document.getElementById('module_id').required = false;
    }
}

// Add event listener for course change
document.getElementById('course_id').addEventListener('change', onCourseChange);
</script>
@endsection
