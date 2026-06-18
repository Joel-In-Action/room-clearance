<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Login</title>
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
    margin: 0; /* reset default margin */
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
    align-items: stretch; /* ensures full width for children */
  }

  /* Center the header */
  h2 {
    margin-bottom: 20px;
    text-align: center; /* centers the text */
  }

  /* Style labels to be on top with spacing */
  label {
    display: block;
    margin-bottom: 6px;
    font-size: 14px;
    font-weight: 600;
  }

  /* Style inputs with bottom border only */
  input, select {
    color: var(--text);
    width: 100%;
    padding: 10px;
    border: none;
    border-bottom: 2px solid var(--border);
    background: transparent;
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s, box-shadow 0.3s;
  }

  input:focus, select:focus {
    border-color: var(--accent);
    box-shadow: 0 2px 4px rgba(245, 158, 11, 0.3);
  }

  input:hover, select:hover {
    border-color: var(--accent);
  }

  /* Spacing for input groups */
  div {
    margin-top: 10px;
  }

  /* Align checkbox label */
  label[for="remember_me"] {
    display: inline-flex;
    align-items: center;
  }

  /* Style for the actions section */
  .actions {
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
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
    background-color: #d9730b;
  }

  a {
    font-size: 14px;
    color: var(--text-muted);
    text-decoration: underline;
  }
</style>
</head>
<body>

  <form method="POST" action="/login">
  <h2>Login</h2>
  <!-- CSRF token if needed -->
   @csrf
  <div>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" required autofocus autocomplete="username" />
  </div>
  <div>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required autocomplete="current-password" />
  </div>
  <div class="actions">
    <button type="submit">Log in</button>
  </div>
</form>

</body>
</html>