@props(['title' => 'Spelshop'])

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body>
    <header>
        <h1>De Coulisse</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/voorstellingen">voorstellingen</a>
            <a href="/genres">genres</a>
        </nav>
        <hr>
    </header>

    <main>
        {{ $slot }}
    </main>

    <hr>
    <footer>
        <p>&copy; {{ date('Y') }} De Coulisse</p>
    </footer>
</body>
</html>