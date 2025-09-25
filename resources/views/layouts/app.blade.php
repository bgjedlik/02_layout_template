<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blade template</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>
<body>
    <div class="flex flex-col min-h-screen">
        @include('layouts.header')
        @include('layouts.nav')

        <div class="flex-1">
            @yield('content')
        </div>

        @include('layouts.footer')
    </div>
</body>
</html>
