<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    <!-- You can add session or error messages here if needed -->

    <form method="POST" action="/register">
        <!-- CSRF token should be included if necessary -->
        
        <!-- Name -->
        <div>
            <label for="name">Name</label><br />
            <input id="name" type="text" name="name" required autofocus autocomplete="name" />
        </div>

        <!-- Email Address -->
        <div style="margin-top: 10px;">
            <label for="email">Email</label><br />
            <input id="email" type="email" name="email" required autocomplete="username" />
        </div>

        <!-- Password -->
        <div style="margin-top: 10px;">
            <label for="password">Password</label><br />
            <input id="password" type="password" name="password" required autocomplete="new-password" />
        </div>

        <!-- Confirm Password -->
        <div style="margin-top: 10px;">
            <label for="password_confirmation">Confirm Password</label><br />
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <!-- Buttons and link -->
        <div style="margin-top: 15px; display: flex; justify-content: flex-end; gap: 10px;">
            <a href="/login" style="text-decoration: underline; font-size: 14px;">Already registered?</a>
            <button type="submit">Register</button>
        </div>
    </form>
</body>
</html>