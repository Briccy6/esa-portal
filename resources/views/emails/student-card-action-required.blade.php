<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student card action required</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,sans-serif;color:#17243b;">
    <main style="max-width:620px;margin:0 auto;background:#fff;border:1px solid #dce5ed;border-radius:16px;overflow:hidden;">
        <header style="padding:24px 28px;background:linear-gradient(120deg,#10243d,#17445b 70%,#0f766e);color:#fff;">
            <p style="margin:0 0 8px;font-size:12px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">Student records</p>
            <h1 style="margin:0;font-size:23px;">Student card action required</h1>
        </header>
        <section style="padding:26px 28px;">
            <p style="margin-top:0;">Hello {{ $student->full_name }},</p>
            <p>Your student card cannot be issued yet. Please complete the required action below.</p>

            @if($notice->missing_profile_fields)
                <div style="margin:20px 0;padding:18px;border-left:4px solid #d26c4f;background:#fff7ed;border-radius:8px;">
                    <h2 style="margin:0 0 10px;font-size:16px;">Complete your profile</h2>
                    <p style="margin:0 0 8px;">Please add or verify:</p>
                    <ul style="margin:0;padding-left:20px;">
                        @foreach($notice->missing_profile_fields as $field)
                            <li style="margin:4px 0;">{{ $field }}</li>
                        @endforeach
                    </ul>
                    <p style="margin:14px 0 0;"><a href="{{ route('students.profile') }}">Open your profile</a></p>
                </div>
            @endif

            @if((float) $notice->amount_due > 0)
                <div style="margin:20px 0;padding:18px;border-left:4px solid #0f766e;background:#eff8f6;border-radius:8px;">
                    <h2 style="margin:0 0 8px;font-size:16px;">Pay the student card fee</h2>
                    <p style="margin:0;">Outstanding balance: <strong>{{ number_format((float) $notice->amount_due, 0) }} RWF</strong></p>
                    <p style="margin:14px 0 0;"><a href="{{ route('student.payment') }}">Open student payments</a></p>
                </div>
            @endif

            <p>After these items are complete, the accountant can issue your card.</p>
            <p style="margin-bottom:0;">This notice will also appear in your student dashboard when you sign in.</p>
        </section>
    </main>
</body>
</html>
