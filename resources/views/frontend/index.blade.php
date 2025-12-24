<!DOCTYPE html>
<html>

<head>
    <title>Blog Page</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .container {
            width: 80%;
            margin: auto;
        }

        .blog {
            background: #fff;
            padding: 20px;
            margin: 20px 0;
        }

        img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h1>My Blog</h1>
            @guest
                <a href="{{ route('login') }}" class="login-btn">Login</a>
            @endguest
            @auth
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            @endauth
        </div>

        @foreach ($blogs as $blog)
            <div class="blog">
                <a href="{{ route('blogs.show', $blog->id) }}">
                    <h2>{{ $blog->title }}</h2>
                </a>
            </div>
        @endforeach
    </div>

</body>

</html>
