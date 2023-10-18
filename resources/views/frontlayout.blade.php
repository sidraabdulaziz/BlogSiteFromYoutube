<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{url('lib/bs5/bootstrap.min.css')}}">
    <!-- <link rel="stylesheet" href="/lib/bs5/bootstrap.min.css"> -->

</head>

<body>

    <!-- Navebar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary bg-dark" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="{{url('/')}}">CodeArtisanLab</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{url('/')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('all_categories')}}">Categories</a>
                    </li>
                    @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('login')}}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('register')}}">Register</a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('save-post-form')}}">Add Post</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{url('manage-posts')}}">Manage Posts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" href="{{url('logout')}}">Logout</a>
                    </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    <!-- Navebar End -->

    <!-- Get Latest Post -->
    <main class="container mt-4">

        @yield('main')

    </main>
    <!-- Jquery -->
    <script type="text/javascript" src="{{url('lib/jquery.min.js')}}"></script>
    <!-- BS4 js -->
    <script type="text/javascript" src="{{url('lib/bs5/bootstrap.bundle.min.js')}}"></script>
</body>

</html>