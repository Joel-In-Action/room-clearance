<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Confirm Password</title>
</head>
<body>
    <div style="margin-bottom: 1rem; font-size: 0.9rem; color: #4B5563;">
        This is a secure area of the application. Please confirm your password before continuing.
    </div>

    <!-- You can display error messages here if needed -->
    <!-- Example: -->
    <!-- <div style="color: red;">Error message here</div> -->

    <form method="POST" action="/password/confirm">
        <!-- CSRF token should be included here if your backend requires it -->

        <!-- Password -->
        <div>
            <label for="password">Password</label><br />
            <input id="password" type="password" name="password" required autocomplete="current-password" />
        </div>

        <!-- Submit Button -->
        <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
            <button type="submit" style="padding: 0.5rem 1rem;">Confirm</button>
        </div>
    </form>
</body>
</html>