<!DOCTYPE html>
<html>

<head>
    <title>{{ $blog->title }}</title>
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

        a {
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container">

        <a href="{{ route('blogs.index') }}">← Back to Blogs</a>

        <div class="blog">
            <h1>{{ $blog->title }}</h1>

            @if ($blog->image)
                <img src="{{ asset('uploads/blog_images/' . $blog->image) }}" alt="Blog Image">
            @endif

            <p>{{ $blog->content }}</p>
        </div>
    </div>
</body>

</html>
