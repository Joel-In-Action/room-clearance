<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <!-- Session Status -->
    <!-- You can add a message here if needed -->

    <form method="POST" action="/login">
        <!-- CSRF token should be added if needed, depending on backend setup -->
        
        <!-- Email Address -->
        <div>
            <label for="email">Email</label><br />
            <input id="email" type="email" name="email" required autofocus autocomplete="username" />
        </div>

        <!-- Password -->
        <div style="margin-top: 10px;">
            <label for="password">Password</label><br />
            <input id="password" type="password" name="password" required autocomplete="current-password" />
        </div>

        <!-- Remember Me -->
        <div style="margin-top: 10px;">
            <label for="remember_me" style="display: inline-flex; align-items: center;">
                <input id="remember_me" type="checkbox" name="remember" />
                <span style="margin-left: 8px;">Remember me</span>
            </label>
        </div>

        <!-- Submit Button and Forgot Password -->
        <div style="margin-top: 15px; display: flex; justify-content: flex-end; gap: 10px;">
            <a href="/password-request" style="text-decoration: underline; font-size: 14px;">Forgot your password?</a>
            <button type="submit">Log in</button>
        </div>
    </form>
</body>
</html>