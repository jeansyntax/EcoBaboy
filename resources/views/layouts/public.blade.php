<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Welcome') | ECO BABOY</title>
<meta name="description" content="ECO BABOY is an eco-friendly hog farm manager: plan pen space, track pigs, report pig health early and map ASF cases.">
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
<meta name="theme-color" content="#4d6b3c">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
</head>
<body>
@yield('content')
@stack('scripts')
</body>
</html>
