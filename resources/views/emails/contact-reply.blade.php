<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>N7 Real Estate Australia</title>
</head>
<body style="font-family: Arial, sans-serif; color: #18181b; line-height: 1.6; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; padding: 28px;">
        <h2 style="margin-top: 0; color: #1c1c1e;">N7 Real Estate Australia</h2>
        <p>Hello {{ $contact->name ?: 'Valued Client' }},</p>

        <div style="background-color: #f8fafc; border-left: 4px solid #c9a96e; padding: 14px 18px; margin: 18px 0;">
            {!! nl2br(e($replyMessage)) !!}
        </div>

        @if ($contact->message)
            <p style="font-size: 13px; color: #71717a; margin-top: 24px;">
                <strong>Your original message:</strong><br>
                {{ $contact->message }}
            </p>
        @endif

        <p style="font-size: 13px; color: #71717a; margin-top: 24px;">
            Regards,<br>
            <strong>N7 Real Estate Australia</strong>
        </p>
    </div>
</body>
</html>

