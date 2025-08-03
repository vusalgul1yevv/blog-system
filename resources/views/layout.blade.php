<!DOCTYPE html>
<html lang="az">

<head>
    <meta charset="UTF-8">
    <title>Sadə Blog Sistemi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 20px auto;
            padding: 0 15px;
        }

        header,
        footer {
            text-align: center;
            margin-bottom: 20px;
        }

        a {
            color: blue;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        form {
            margin-bottom: 20px;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        button {
            cursor: pointer;
        }
    </style>
</head>

<body>
    <header>
        <h1>Sadə Blog Sistemi</h1>
        <hr>
        <nav>
            <a href="{{ route('blogs.index') }}">Əsas Səhifə</a> |
            <a href="{{ route('blogs.create') }}">Yeni Blog</a>
        </nav>
        <hr>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>© 2025 Vüsalın Blog Sistemi</p>
    </footer>
</body>

</html>