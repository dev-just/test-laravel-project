<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Конференции.РФ | Авторизация</title>
    @vite('resources/css/auth/forms.css')
</head>

<body>
    <div class="container">
        <form action="{{ route('auth.store') }}" method="post">
            @csrf
            <h1>Авторизация пользователя</h1>
            <div class="input-group">
                <input required type="text" name="name" id="name" value="{{ old('name') }}" placeholder=" " autocomplete="username" class="input">
                <label for="name" class="user-label">Имя пользователя</label>
            </div>
            @error('name')
                <p role="alert">{{ $message }}</p>
            @enderror
            <div class="input-group">
                <input required type="password" name="password" id="password" placeholder=" " autocomplete="current-password" class="input">
                <label for="password" class="user-label">Password</label>
            </div>
            @error('password')
                <p role="alert">{{ $message }}</p>
            @enderror

            <button class="register" type="submit">Войти</button>
        </form>
    </div>
</body>

</html>