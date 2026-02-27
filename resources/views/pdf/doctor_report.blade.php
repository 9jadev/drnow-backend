<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Report</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
        }
        h1, h2, h3 {
            margin-top: 1rem;
            font-weight: 700;
        }
        hr {
            margin: 1rem 0;
        }
        p {
            margin-bottom: 0.5rem;
        }
        ul {
            list-style: disc;
            margin-left: 1.5rem;
        }
    </style>
</head>
<body class="p-10 text-gray-800 text-sm leading-relaxed prose prose-sm max-w-none">
    {!! $html !!}
</body>
</html>
