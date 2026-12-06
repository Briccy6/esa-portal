@extends('admin.layout')

@section('title', 'Send WhatsApp Message')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-whatsapp text-success"></i> Send WhatsApp Message
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info" role="note">
                        Only contact people who opted in to WhatsApp messages. Free-form messages can be sent only during WhatsApp's 24-hour customer-service window; outside it, use an approved WhatsApp message template.
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.whatsapp.send') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Phone Number *</label>
                            <input type="text" class="form-control" id="phone_number" name="phone_number"
                                   placeholder="e.g., 0788123456 or +250788123456" required>
                            <small class="form-text text-muted">Enter phone number with or without country code. Rwanda numbers are automatically prefixed with +250.</small>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required
                                      placeholder="Type your message here..."></textarea>
                            <small class="form-text text-muted">Your message is sent as written. Draft examples include an ESA Portal signature.</small>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="testConnection()">
                                <i class="bi bi-check-circle"></i> Send Test Message
                            </button>
                            <small class="d-block text-muted mt-2">Sends a real WhatsApp message to the configured test number.</small>
                        </div>
                    </form>

                    <hr>

                    <h5>Draft examples</h5>
                    <p class="text-muted small">These buttons fill a plain-text draft; they are not approved WhatsApp message templates.</p>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <button type="button" class="btn btn-outline-info w-100" onclick="useTemplate('exam')">
                                <i class="bi bi-journal-text"></i> Exam Notification
                            </button>
                        </div>
                        <div class="col-md-4 mb-3">
                            <button type="button" class="btn btn-outline-success w-100" onclick="useTemplate('marks')">
                                <i class="bi bi-graph-up"></i> Marks Notification
                            </button>
                        </div>
                        <div class="col-md-4 mb-3">
                            <button type="button" class="btn btn-outline-warning w-100" onclick="useTemplate('general')">
                                <i class="bi bi-bell"></i> General Notification
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function testConnection() {
    fetch('{{ route('admin.whatsapp.test') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('WhatsApp connection test successful!');
            } else {
                alert('WhatsApp connection test failed: ' + (data.error || 'Unknown error'));
            }
        })
        .catch(error => {
            alert('Error testing connection: ' + error.message);
        });
}

function useTemplate(type) {
    const message = document.getElementById('message');
    const templates = {
        exam: 'Hello [Student Name],\n\nYou have a new exam scheduled:\n📚 Exam: [Exam Title]\n📅 Date: [Exam Date]\n\nPlease prepare accordingly.\n\nBest regards,\nESA Portal',
        marks: 'Hello [Student Name],\n\nYour marks have been updated:\n📚 Course: [Course Name]\n📊 Marks: [Marks]/[Total]\n📈 Percentage: [Percentage]%\n\nKeep up the good work!\n\nBest regards,\nESA Portal',
        general: '📢 [Subject]\n\n[Your message here]\n\nBest regards,\nESA Portal'
    };

    if (templates[type]) {
        message.value = templates[type];
    }
}
</script>
@endsection
