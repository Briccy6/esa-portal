<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        @page { size: 85.6mm 53.98mm; margin: 0; }
        * { box-sizing: border-box; }
        html, body { width: 85.6mm; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        .print-side { position: relative; width: 85.6mm; height: 53.98mm; overflow: hidden; page-break-inside: avoid; }
        .print-side + .print-side { page-break-before: always; }
        .cr80-card { position: relative; width: 85.6mm; height: 53.98mm; overflow: hidden; color: #172b3b; background: #fff; }
        .front-header { position: absolute; top: 0; left: 0; width: 100%; height: 10mm; padding: 1.4mm 2.7mm; color: #fff; background: #17324b; border-bottom: .4mm solid #c5a363; }
        .front-header > div:first-child { position: absolute; top: 1.5mm; left: 2.7mm; right: 12mm; }
        .school-title { font-size: 7pt; font-weight: bold; line-height: 1.1; }
        .school-motto { margin-top: .35mm; color: #e8cf9f; font-size: 3.2pt; font-weight: bold; }
        .school-address { margin-top: .25mm; font-size: 3pt; }
        .logo-badge { position: absolute; top: 1.2mm; right: 2.7mm; width: 7mm; height: 7mm; padding: .5mm; background: #fff; border-radius: 1.2mm; }
        .logo-badge img { display: block; width: 100%; height: 100%; object-fit: contain; }
        .front-body { position: absolute; top: 10mm; left: 0; width: 100%; height: 43.98mm; padding: 0; }
        .photo-column { position: absolute; top: 1.8mm; left: 2.7mm; width: 20.5mm; }
        .photo-frame { width: 20.5mm; height: 29mm; overflow: hidden; background: #e8edf1; border: .4mm solid #d5dee4; border-radius: 1.3mm; }
        .photo-frame img { width: 100%; height: 100%; object-fit: cover; object-position: top center; }
        .photo-placeholder { color: #496070; font-size: 10pt; font-weight: bold; text-align: center; }
        .details-column { position: absolute; top: 1.8mm; right: 2.7mm; bottom: 1.6mm; left: 25.6mm; }
        .details-column > div { position: static; }
        .student-identity { position: absolute; top: 0; right: 0; left: 0; margin-bottom: 0; padding-bottom: 1mm; border-bottom: .3mm solid #315d56; }
        .student-name { color: #17324b; font-size: 7.3pt; font-weight: bold; line-height: 1.12; overflow-wrap: anywhere; }
        .student-role { margin-top: .5mm; color: #52746e; font-size: 3.5pt; font-weight: bold; letter-spacing: .3pt; text-transform: uppercase; }
        .meta-grid { position: absolute; top: 12mm; right: 0; left: 0; }
        .meta-grid::after { display: block; clear: both; content: ''; }
        .meta-item { float: left; width: 48%; min-height: 6mm; margin: 0 1.5% 1mm 0; }
        .meta-label { display: block; color: #64748b; font-size: 3.5pt; font-weight: bold; letter-spacing: .15pt; text-transform: uppercase; }
        .meta-value { display: block; margin-top: .3mm; color: #243746; font-size: 4.6pt; font-weight: bold; line-height: 1.15; overflow-wrap: anywhere; }
        .meta-value.mono { font-family: monospace; font-size: 4.3pt; }
        .front-contact-strip { position: absolute; right: 0; bottom: 0; left: 0; height: 4mm; padding-top: .9mm; color: #46596c; border-top: .2mm solid #d9e0e5; font-size: 3.8pt; }
        .front-contact-strip span + span { float: right; }
        .front-contact-strip strong { color: #17324b; }
        .back-header { position: absolute; top: 0; left: 0; width: 100%; height: 8mm; padding: 1mm 2.7mm; color: #fff; background: #17324b; border-bottom: .4mm solid #c5a363; text-align: center; }
        .back-header .title { font-size: 5pt; font-weight: bold; line-height: 1.1; }
        .back-header .sub { margin-top: .4mm; color: #e4e9ed; font-size: 3.8pt; }
        .back-body { position: absolute; top: 8mm; right: 0; bottom: 0; left: 0; padding: 0; }
        .notice-box { position: absolute; top: 2mm; right: 2.7mm; left: 2.7mm; height: 22mm; padding: 1.3mm; background: #f7f9fa; border: .2mm solid #d7dfe4; border-left: .7mm solid #52746e; border-radius: 1.5mm; }
        .notice-copy { position: absolute; top: 1.3mm; right: 19mm; bottom: 1.3mm; left: 1.5mm; text-align: center; }
        .notice-title { margin-bottom: .8mm; color: #315d56; font-size: 5pt; font-weight: bold; text-transform: uppercase; }
        .notice-text { color: #334155; font-size: 3.8pt; line-height: 1.3; }
        .notice-text p { margin: 0; }
        .notice-text p + p { margin-top: .8mm; }
        .qr-box { position: absolute; top: 2mm; right: 1.2mm; width: 16mm; height: 16mm; padding: .8mm; background: #fff; border: .2mm solid #cbd5da; border-radius: 1.2mm; text-align: center; }
        .qr-caption { margin-bottom: .4mm; color: #315d56; font-size: 3pt; font-weight: bold; text-transform: uppercase; }
        .qr-box svg, .qr-box img { width: 12.8mm; height: 12.8mm; }
        .qr-unavailable { font-size: 3pt; }
        .student-contact { position: absolute; top: 25mm; right: 2.7mm; left: 2.7mm; height: 7.5mm; padding: 1mm 1.3mm; background: #f2f5f6; border: .2mm solid #d7dfe4; border-radius: 1mm; }
        .student-contact > div { float: left; width: 48%; margin-right: 2%; }
        .student-contact-label { display: block; margin-bottom: .3mm; color: #64748b; font-size: 3pt; font-weight: bold; text-transform: uppercase; }
        .student-contact strong { display: block; color: #243746; font-size: 3.6pt; line-height: 1.15; overflow-wrap: anywhere; }
        .back-footer { position: absolute; right: 2.7mm; bottom: 0; left: 2.7mm; height: 9mm; padding-top: .7mm; border-top: .2mm dashed #a9bdca; }
        .office-info { position: absolute; top: 1mm; left: 0; width: 57%; color: #334b5f; font-size: 3.5pt; line-height: 1.25; text-align: center; overflow-wrap: anywhere; }
        .signature-block { position: absolute; top: 0; right: 0; width: 40%; text-align: center; }
        .signature-line { width: 22mm; height: 3mm; margin: 0 auto; border-bottom: .3mm solid #334155; }
        .signature-image { display: block; width: 22mm; height: 4mm; margin: 0 auto; object-fit: contain; object-position: center bottom; }
        .signature-label { font-size: 3.5pt; font-weight: bold; }
        .signature-role { color: #64748b; font-size: 3pt; }
    </style>
</head>
<body>
    @foreach($cards as $card)
        <div class="print-side">
            @include('students.partials.student-card-side', [
                'card' => $card,
                'side' => 'front',
                'idPrefix' => 'course-front-',
                'schoolName' => $schoolName,
                'schoolAddress' => $schoolAddress,
                'schoolPhone' => $schoolPhone,
                'schoolEmail' => $schoolEmail,
                'schoolWebsite' => $schoolWebsite,
                'logoUrl' => $logoUrl,
                'fallbackLogoUrl' => $fallbackLogoUrl,
                'signatureUrl' => $signatureUrl,
                'schoolInfo' => $schoolInfo,
            ])
        </div>
        <div class="print-side">
            @include('students.partials.student-card-side', [
                'card' => $card,
                'side' => 'back',
                'idPrefix' => 'course-back-',
                'schoolName' => $schoolName,
                'schoolAddress' => $schoolAddress,
                'schoolPhone' => $schoolPhone,
                'schoolEmail' => $schoolEmail,
                'schoolWebsite' => $schoolWebsite,
                'logoUrl' => $logoUrl,
                'fallbackLogoUrl' => $fallbackLogoUrl,
                'signatureUrl' => $signatureUrl,
                'schoolInfo' => $schoolInfo,
            ])
        </div>
    @endforeach
</body>
</html>
