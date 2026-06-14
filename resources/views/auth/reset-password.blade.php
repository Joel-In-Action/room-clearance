<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reset Password</title>
</head>
<body>
    <form method="POST" action="/password/store">
        <!-- CSRF token should be included here if needed -->

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="<!-- insert token value here -->" />

        <!-- Email Address -->
        <div>
            <label for="email">Email</label><br />
            <input
                id="email"
                type="email"
                name="email"
                required
                autofocus
                autocomplete="username"
                value="<!-- insert old email or request email here -->"
            />
            <!-- Error messages for email can be shown here -->
        </div>

        <!-- Password -->
        <div style="margin-top: 1rem;">
            <label for="password">Password</label><br />
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />
            <!-- Error messages for password can be shown here -->
        </div>

        <!-- Confirm Password -->
        <div style="margin-top: 1rem;">
            <label for="password_confirmation">Confirm Password</label><br />
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />
            <!-- Error messages for password confirmation can be shown here -->
        </div>

        <!-- Submit Button -->
        <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
            <button type="submit" style="padding: 0.5rem 1rem;">Reset Password</button>
        </div>
    </form>
</body>
</html>