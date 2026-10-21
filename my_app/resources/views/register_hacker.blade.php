<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hacker Registration</title>
    <link rel="stylesheet" href="{{ asset('css\style.css') }}">
</head>
<body>
    <div class="container">
        <h2>Hacker Register</h2>
        <form action="/save-hacker" method="post">
            @csrf
            <div class="input-group">
                <input type="text" name="name" id="nameInput" required placeholder=" ">
                <label for="nameInput">Name</label>
            </div>

            <div class="input-group">
                <input type="number" name="age" id="ageInput" min="18" max="100" placeholder=" " required>
                <label for="nameInput">Age</label>
            </div>

            <div class="input-group">
                <input type="text" name="languages" id="languagesInput" required placeholder=" ">
                <label for="languagesInput">Languages</label>
            </div>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>