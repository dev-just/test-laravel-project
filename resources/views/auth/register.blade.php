<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Конференции.РФ | Регистрация пользователя</title>
    @vite('resources/css/auth/forms.css')
</head>

<body>
    <div class="container">
        <form action="{{ route('register') }}" method="post" autocomplete="off">
            @csrf
            <h1>Регистрация пользователя</h1>
            <div class="input-group">
                <input required type="text" name="name" id="name" placeholder=" " class="input">
                <label for="name" class="user-label">Name</label>
            </div>
            <div class="input-group">
                <input required type="email" name="email" id="email" placeholder=" " class="input">
                <label for="email" class="user-label">Email</label>
            </div>
            <div class="input-group">
                <input required type="password" name="password" id="password" placeholder=" " class="input">
                <label for="password" class="user-label">Password</label>
            </div>
            <div class="input-group">
                <input required type="password" name="password_confirmation" id="password_confirmation" placeholder=" " class="input">
                <label for="password_confirmation" class="user-label">Confirm password</label>
            </div>

            <button class="register" type="submit">Зарегистрироваться</button>
        </form>
    </div>
</body>

</html>