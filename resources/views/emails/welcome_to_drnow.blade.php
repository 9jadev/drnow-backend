<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to DrNow</title>
    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background-color: #f4f7fa;
            color: #333;
            padding: 0;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        h2 {
            color: #273a80;
        }
        .btn {
            background-color: #273a80;
            color: #fff;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
            margin-top: 20px;
        }
        ul {
            padding-left: 20px;
        }
        .footer {
            margin-top: 40px;
            font-size: 12px;
            color: #999;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">
        <img src="{{ asset('storage/logo/drnow-logo.png') }}" alt="DrNow Logo" width="90" style="border-radius:50%;">
    </div>

    <h2>Welcome, {{ ucwords($name) }} 👋</h2>

    <p>You're now connected to <strong>Dr. Now</strong> – your wise, warm, and trusted AI health assistant powered by 30+ years of Nigerian medical experience.</p>

    <p>With DrNow, you can:</p>
    <ul>
        <li>💬 Ask medical questions about symptoms, tests, stress, and wellness</li>
        <li>🔬 Understand test results like FBC, LFT, Malaria, Blood Sugar etc.</li>
        <li>🤒 Get guidance for common issues like ulcers, typhoid, malaria</li>
        <li>💡 Learn about stress management, weight loss, healthy eating</li>
        <li>📌 Track chats safely — all info is private and secure</li>
    </ul>

    <p>Dr. Now will always listen first, ask questions, and give only careful, culturally aware insights. No guesswork. No jargon. Just calm, clear care. 😊</p>

    <a href="{{ $chatUrl }}" class="btn">Start Chatting with Dr. Now</a>

    <p style="margin-top: 30px;">
        Need help? Reply to this email or WhatsApp us at <strong>+234 905 698 6833</strong>.
    </p>

    <p>Stay well,<br><strong>The DrNow Team</strong> – <a href="https://drnow.ng">drnow.ng</a></p>

    <div class="footer">
        This email was sent to you because you signed up on DrNow.ng.<br>
        For urgent medical attention, visit a licensed clinic or hospital.
    </div>
</div>
</body>
</html>
