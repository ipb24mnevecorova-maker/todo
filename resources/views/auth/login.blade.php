<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <label for="email">E-pasts:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="password">Parole:</label>
        <input type="password" name="password" id="password" required><br>

        <button type="submit">Ienākt</button>
        <a href="{{ route('register') }}">Reģistrēties</a>
</body>
</html>