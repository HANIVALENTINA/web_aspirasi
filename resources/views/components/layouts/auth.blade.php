<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="min-h-screen bg-gradient-to-br from-[#F3E5FF] via-[#E4C7FF] to-[#D4B5F0] flex items-center justify-center p-6">

    {{ $slot }}

</body>
</html>