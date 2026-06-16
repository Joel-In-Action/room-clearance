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
    margin: 0;
  }

  form {
    background: var(--surface);
    padding: 30px;
    border-radius: var(--radius);
    max-width: 400px;
    width: 100%;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    align-items: stretch;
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

  /* Inputs and select with bottom border only */
  input, select {
    color: var(--text);
    width: 100%;
    padding: 10px;
    border: none;
    border-bottom: 1px solid var(--border);
    background: transparent;
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 14px;
  }

  input:focus, select:focus {
    outline: none;
    border-bottom-color: var(--accent);
    box-shadow: none;
  }

  /* Spacing for each input group */
  div {
    margin-top: 10px;
  }

  /* Actions container at the bottom */
  .actions {
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  /* Style buttons */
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

  /* Style links */
  a {
    font-size: 14px;
    color: var(--text-muted);
    text-decoration: underline;
  }
</style>
</head>
<body>

<form method="POST" action="/register">
  <h2>Register</h2>
  <!-- CSRF token if needed -->
  <div>
    <label for="name">Name</label>
    <input id="name" type="text" name="name" required autofocus autocomplete="name" />
  </div>
  <div>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" required autocomplete="username" />
  </div>
  <div>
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
  <div>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required autocomplete="new-password" />
  </div>
  <div>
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