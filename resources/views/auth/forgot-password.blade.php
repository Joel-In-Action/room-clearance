<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Password Reset</title>
</head>
<body>
    <div style="margin-bottom: 1rem; font-size: 0.9rem; color: #4B5563;">
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
    </div>

    <!-- You can display session status message here -->
    <!-- Example: -->
    <!-- <div style="margin-bottom: 1rem; color: green;">Your message here</div> -->

    <form method="POST" action="/password/email">
        <!-- CSRF token should be included here if needed -->

        <!-- Email Address -->
        <div>
            <label for="email">Email</label><br />
            <input id="email" type="email" name="email" required autofocus />
        </div>

        <!-- Submit Button -->
        <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
            <button type="submit" style="padding: 0.5rem 1rem;">Email Password Reset Link</button>
        </div>
    </form>
</body>
</html>