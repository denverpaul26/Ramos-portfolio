<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Portfolio - Web Developer')</title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">

    <!-- Font Awesome -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

</head>

<body class="bg-danger-subtle">

    <!-- Navigation -->

    <nav class="navbar navbar-dark bg-primary-subtle fixed-top">

        <div class="container d-flex justify-content-between">

            <a class="navbar-brand d-inline text-dark px-3" href="{{ route('portfolio.contact') }}">Portfolio</a>

        <div>
            <a class="navbar-brand d-inline text-dark px-3" href="#about">About</a>
            <a class="navbar-brand d-inline text-dark px-3" href="#projects">Projects</a>
            <a class="navbar-brand d-inline text-dark px-3" href="#contacts">Contacts</a> 

            <!-- Navigation items -->
        </div>

        </div>

    </nav>

    <!-- Main Content -->

    @yield('content')

    <!-- Footer -->

    <footer>

        <div class="container">

            <p>© {{ date('Y') }} Portfolio. Built with Laravel {{ app()->version() }}</p>

        </div>

    </footer>

</body>

</html>