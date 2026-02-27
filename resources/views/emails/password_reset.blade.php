<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your New Password</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 30px; border-radius: 8px; text-align: center;">

        <img src="{{ url('storage/logo/drnow-logo.png') }}" alt="DrNow Logo" width="90" style="border-radius: 50%; margin-bottom: 20px;">

        <h2 style="text-align: left;">Hello {{ $name }},</h2>

        <p style="text-align: left;">Your password has been reset.</p>

        <p style="text-align: left;"><strong>Here is your new password:</strong></p>
        <p style="font-size: 18px; background-color: #f0f0f0; padding: 10px; border-radius: 5px; font-weight: bold; text-align: left;">
            {{ $password }}
        </p>

        <p style="text-align: left;">Please log in and change your password as soon as possible for security reasons.</p>

        <p style="margin-top: 30px; text-align: left;">
            <a href="{{ $loginUrl }}" style="display: inline-block; padding: 10px 20px; background-color: #3490dc; color: #fff; text-decoration: none; border-radius: 5px;">
                Continue
            </a>
        </p>

        <p style="text-align: left;">If you did not request this, please contact support immediately.</p>

        <p style="margin-top: 40px; text-align: left;">Thanks,<br>The {{ config('app.name') }} Team</p>
    </div>
</body>
</html>
