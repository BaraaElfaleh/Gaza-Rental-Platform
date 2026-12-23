<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        body { font-family: system-ui, sans-serif; text-align: center; padding: 15vh 1rem; }
    </style>
</head>
<body>
    <h1>@yield('title')</h1>
    <p>@yield('message')</p>
    <a href="/">العودة للرئيسية</a>
</body>
</html>
