<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create quotation | Softlix</title>
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ versioned_asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ versioned_asset('css/guest-quotation.css') }}">
    <script defer src="{{ versioned_asset('js/guest-quotation.js') }}"></script>
</head>
<body class="landing guest-editor">
<main>
    <a class="landing-brand m-3" href="{{ route('home') }}"><span class="landing-brand-mark">Q</span> Softlix</a>
    @include('public.guest-form')
</main>
</body>
</html>
