@php
    $student = $card->student;
    $studentName = strtoupper($student?->full_name ?: 'Student name not recorded');
    $regNumber = $student?->reg_number ?: ($card->reg_number ?: 'Not recorded');
    $course = $student?->course?->course_name ?: ($card->course ?: 'Not recorded');
    $branch = $student?->branch?->name ?: ($card->branch ?: 'Not recorded');
    $academicYear = $student?->academicYear?->year ?: ($card->academic_year ?: 'Not recorded');
    $shift = strtolower((string) ($student?->shift ?? ''));
    $shiftLabel = $shift === 'morning' ? 'Day' : ($shift !== '' ? ucfirst($shift) : 'Not recorded');
    $issuedOn = $card->issued_at?->format('M d, Y') ?? 'Not recorded';
    $validUntil = $card->expires_at?->format('M d, Y') ?? 'Not recorded';
    $schoolMotto = 'Come to learn, serve with confidence';
    $photoValue = $student?->passport_photo ?: ($card->passport_photo ?? null);
    $studentPhotoUrl = null;
    if ($photoValue) {
        if (str_starts_with($photoValue, 'data:image/')) {
            $studentPhotoUrl = $photoValue;
        } elseif (strlen($photoValue) >= 500) {
            $studentPhotoUrl = 'data:image/jpeg;base64,' . $photoValue;
        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($photoValue)) {
            $mime = \Illuminate\Support\Facades\Storage::disk('public')->mimeType($photoValue) ?: 'image/jpeg';
            $studentPhotoUrl = 'data:' . $mime . ';base64,' . base64_encode(\Illuminate\Support\Facades\Storage::disk('public')->get($photoValue));
        } elseif (filter_var($photoValue, FILTER_VALIDATE_URL)) {
            $studentPhotoUrl = $photoValue;
        }
    }
    $signatoryName = trim((string) ($schoolInfo?->principal_name ?? '')) ?: 'Name not recorded';
    $signatureUrl = $signatureUrl ?? $schoolInfo?->principal_signature_url;
@endphp

@if($side === 'front')
<div id="{{ $idPrefix }}{{ $card->id }}" class="cr80-card cr80-front">
    <div class="front-header">
        <div>
            <div class="school-title">{{ $schoolName }}</div>
            <div class="school-motto">{{ $schoolMotto }}</div>
            @if($schoolAddress)<div class="school-address">{{ $schoolAddress }}</div>@endif
        </div>
        <div class="logo-badge">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $schoolName }} logo" data-fallback-src="{{ $fallbackLogoUrl ?? '' }}" onerror="if (this.dataset.fallbackSrc) { this.onerror = null; this.src = this.dataset.fallbackSrc; }" loading="eager">
            @else
                <img src="{{ $fallbackLogoUrl ?? \App\Helpers\LogoHelper::getLogoUrl() }}" alt="{{ $schoolName }} logo" loading="eager">
            @endif
        </div>
    </div>
    <div class="front-body">
        <div class="photo-column">
            <div class="photo-frame">
                @if($studentPhotoUrl)
                    <img src="{{ $studentPhotoUrl }}" alt="{{ $studentName }}">
                @else
                    <div class="photo-placeholder">{{ strtoupper(substr($studentName, 0, 1)) }}</div>
                @endif
            </div>
        </div>
        <div class="details-column">
            <div>
                <div class="student-identity">
                    <div class="student-name">{{ $studentName }}</div>
                    <div class="student-role">Student • Official ID</div>
                </div>
                <div class="meta-grid">
                    <div class="meta-item"><span class="meta-label">Reg. Number</span><span class="meta-value mono">{{ $regNumber }}</span></div>
                    <div class="meta-item"><span class="meta-label">Academic Year</span><span class="meta-value">{{ $academicYear }}</span></div>
                    <div class="meta-item"><span class="meta-label">Course / Combination</span><span class="meta-value">{{ $course }}</span></div>
                    <div class="meta-item"><span class="meta-label">Branch</span><span class="meta-value">{{ $branch }}</span></div>
                    <div class="meta-item"><span class="meta-label">Shift</span><span class="meta-value">{{ $shiftLabel }}</span></div>
                </div>
            </div>
            <div class="front-contact-strip">
                <span><strong>Issued:</strong> {{ $issuedOn }}</span>
                <span><strong>Valid until:</strong> {{ $validUntil }}</span>
            </div>
        </div>
    </div>
</div>
@else
<div id="{{ $idPrefix }}{{ $card->id }}" class="cr80-card cr80-back">
    <div class="back-header">
        <div class="title">{{ strtoupper($schoolName) }} — STUDENT CARD</div>
        <div class="sub">{{ $regNumber }}</div>
    </div>
    <div class="back-body">
        <div class="notice-box">
            <div class="notice-copy">
                <div class="notice-title">Important Notice</div>
                <div class="notice-text">
                    <p><strong>If Found:</strong> Please return this card to Excellent Servant Academy administration office.</p>
                    <p><strong>Warning:</strong> This card is institutional property. Unauthorized use or modification is prohibited.</p>
                </div>
            </div>
            <div class="qr-box">
                <div class="qr-caption">Verify Card</div>
                @if($card->qr_code)
                    @if(str_starts_with($card->qr_code, 'data:image/svg+xml'))
                        <img src="{{ $card->qr_code }}" alt="Student card verification QR code">
                    @else
                        {!! $card->qr_code !!}
                    @endif
                @else
                    <div class="qr-unavailable">QR unavailable</div>
                @endif
            </div>
        </div>
        <div class="student-contact">
            <div>
                <span class="student-contact-label">Student phone</span>
                <strong>{{ $student?->phone ?: 'Not recorded' }}</strong>
            </div>
            <div>
                <span class="student-contact-label">Student email</span>
                <strong>{{ $student?->email ?: 'Not recorded' }}</strong>
            </div>
        </div>
        <div class="back-footer">
            <div class="office-info">
                @if($schoolWebsite)<strong>{{ $schoolWebsite }}</strong><br>@endif
                @if($schoolAddress){{ $schoolAddress }}<br>@endif
                @if($schoolPhone){{ $schoolPhone }}@endif
                @if($schoolPhone && $schoolEmail) • @endif
                @if($schoolEmail){{ $schoolEmail }}@endif
                @unless($schoolWebsite || $schoolAddress || $schoolPhone || $schoolEmail)
                    School contact details not recorded
                @endunless
            </div>
            <div class="signature-block">
                @if($signatureUrl)
                    <img src="{{ $signatureUrl }}" alt="Authorized signature" class="signature-image">
                @else
                    <div class="signature-line"></div>
                @endif
                <div class="signature-label">{{ $signatoryName }}</div>
                <div class="signature-role">Authorized Signature</div>
            </div>
        </div>
    </div>
</div>
@endif
