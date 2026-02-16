<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Desa Waitii</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body>
    <nav id="header">
        @yield('navigation')
    </nav>

    <main id="paint-text">
        @yield('maincontent')
    </main>

    <footer>
        @yield('footer')
    </footer>

</body>
</html>