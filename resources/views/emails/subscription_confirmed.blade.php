<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subscription Confirmed – DrNow</title>
</head>
<body style="margin:0; padding:0; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color:#f4f6f8;">

    <table align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; margin:40px auto; background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08);">

        <!-- Header Logo -->
        <tr>
            <td align="center" style="padding:40px 0 20px;">
                <img src="{{ asset('storage/logo/drnow-logo.png') }}" alt="DrNow Logo" width="90" style="border-radius:50%;">
            </td>
        </tr>

        <!-- Greeting & Message -->
        <tr>
            <td style="padding:0 30px 10px;">
                <h2 style="color:#1f2937; font-size:24px; margin-bottom:10px;">Hi {{ ucwords($user->member_name) }},</h2>
                <p style="font-size:16px; color:#4b5563; line-height:1.6;">
                    Your subscription to <strong>DrNow</strong> is confirmed 🎉. You're now connected to Nigeria’s most trusted AI-powered health assistant.
                </p>
            </td>
        </tr>

        <!-- Subscription Details -->
        <tr>
            <td style="padding:10px 30px 0;">
                <h3 style="color:#1f2937; font-size:18px; margin-top:20px;">📋 Subscription Details</h3>
                <table width="100%" cellpadding="8" cellspacing="0" style="margin-top:10px; font-size:15px; color:#374151;">
                    <tr>
                        <td><strong>Plan:</strong></td>
                        <td>{{ $plan_name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Amount Paid:</strong></td>
                        <td>₦{{ number_format($amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Duration:</strong></td>
                        <td>{{ $duration }}</td>
                    </tr>
                    <tr>
                        <td><strong>Activation Date:</strong></td>
                        <td>{{ \Carbon\Carbon::parse($start_date)->format('F j, Y') }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- CTA Button -->
        <tr>
            <td style="padding:30px 30px 20px; text-align:center;">
                <a href="https://app.drnow.ng" style="display:inline-block; background-color:#4F46E5; color:#ffffff; padding:14px 28px; border-radius:8px; font-weight:600; font-size:16px; text-decoration:none;">
                    👉 Start Consultation
                </a>
            </td>
        </tr>

        <!-- Support Info -->
        <tr>
            <td style="padding:0 30px 20px;">
                <p style="font-size:14px; color:#6b7280; line-height:1.5;">
                    Need help? Just reply to this email or contact our support team on WhatsApp at <strong>+234 905 698 6833</strong>.
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding:20px 30px 40px;">
                <p style="font-size:13px; color:#9ca3af; text-align:center; margin:0;">
                    &copy; {{ now()->year }} DrNow. All rights reserved.
                </p>
            </td>
        </tr>
    </table>

</body>
</html>
