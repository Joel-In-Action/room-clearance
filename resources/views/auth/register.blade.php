<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Register</title>
<style>
  :root {
    --bg:          #0F172A;
    --sidebar-bg:  #1E293B;
    --surface:     #1E293B;
    --surface-2:   #334155;
    --border:      #334155;
    --text:        #F1F5F9;
    --text-muted:  #94A3B8;
    --text-dim:    #64748B;
    --vacant:      #22C55E;
    --inhouse:     #3B82F6;
    --departure:   #EF4444;
    --waiting:     #F59E0B;
    --ready:       #A855F7;
    --accent:      #F59E0B;
    --radius:      10px;
    --sidebar-w:   260px;
  }

  body {
    background: var(--bg);
    font-family: 'Inter', system-ui, sans-serif;
    color: var(--text);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }

  form {
    background: var(--surface);
    padding: 30px;
    border-radius: var(--radius);
    max-width: 400px;
    width: 100%;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  }

  h2 {
    margin-bottom: 20px;
    text-align: center;
  }

  label {
    font-size: 14px;
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
  }

  input, select {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    background: #fff;
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 14px;
  }

  input:focus, select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.3);
  }

  /* Buttons and links container */
  .actions {
    margin-top: 20px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
  }

  button {
    background-color: var(--accent);
    color: #0F172A;
    border: none;
    padding: 10px 20px;
    border-radius: var(--radius);
    font-size: 14px;
    cursor: pointer;
    font-weight: 600;
    transition: background-color 0.3s;
  }

  button:hover {
    background-color: #d9730b; /* darker shade for hover */
  }

  a {
    font-size: 14px;
    color: var(--text-muted);
    text-decoration: underline;
  }
</style>
</head>
<body>

<h2>Register</h2>
<form method="POST" action="/register">
  <!-- CSRF token if needed -->
  <div>
    <label for="name">Name</label>
    <input id="name" type="text" name="name" required autofocus autocomplete="name" />
  </div>
  <div style="margin-top: 10px;">
    <label for="email">Email</label>
    <input id="email" type="email" name="email" required autocomplete="username" />
  </div>
  <div style="margin-top: 10px;">
    <label for="role">Role</label>
    <select id="role" name="role" required>
      <option value="">Select Role</option>
      <option value="reception">Reception</option>
      <option value="supervisor">Supervisor</option>
      <option value="maintenance">Maintenance</option>
      <option value="housekeeping">Housekeeping</option>
      <option value="it">IT</option>
    </select>
  </div>
  <div style="margin-top: 10px;">
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required autocomplete="new-password" />
  </div>
  <div style="margin-top: 10px;">
    <label for="password_confirmation">Confirm Password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
  </div>
  <div class="actions">
    <a href="/login">Already registered?</a>
    <button type="submit">Register</button>
  </div>
</form>

</body>
</html>