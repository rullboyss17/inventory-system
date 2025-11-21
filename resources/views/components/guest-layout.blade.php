<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="{{ asset('build/assets/app.css') }}">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col justify-center items-center">
    <div class="w-full max-w-md p-6 bg-white rounded shadow-md">
        {{ $slot }}
    </div>
</body>
</html>
