<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'پیش‌نمایش صفحه' }}</title>
    @include('page-builder::partials.fonts')
    @stack('styles')
</head>
<body data-page-builder-fallback-layout>
    @yield('content')
    @stack('scripts')
</body>
</html>
