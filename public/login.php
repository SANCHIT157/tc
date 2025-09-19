<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Future Letters ✉️ – Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #667eea, #764ba2);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      background: #fff;
      padding: 40px;
      width: 400px;
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
      text-align: center;
    }

    h1 {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    h2 {
      font-size: 15px;
      font-weight: 500;
      color: #777;
      margin-bottom: 25px;
    }

    .tab-switch {
      display: flex;
      justify-content: center;
      border: 1px solid #ccc;
      border-radius: 50px;
      margin-bottom: 25px;
      overflow: hidden;
    }

    .tab-switch button {
      flex: 1;
      padding: 10px 0;
      border: none;
      background: transparent;
      cursor: pointer;
      font-weight: bold;
      transition: all 0.3s ease;
      position: relative;
      z-index: 2;
    }

    .tab-switch .active {
      background-color: #667eea;
      color: #fff;
      border-radius: 50px;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    input[type="email"],
    input[type="password"] {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    button.login-btn {
      background-color: #667eea;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button.login-btn:hover {
      background-color: #5a67d8;
    }
  </style>
</head>
<body>


<div class="form-container">
<?php if (isset($_GET['verify_sent'])): ?>
  <div style="background:#d4edda;color:#155724;
              padding:12px 20px;margin:20px auto;
              border:1px solid #c3e6cb;border-radius:6px;
              max-width:450px;text-align:center;">
    ✅ Registration successful! We've sent a verification link to your e-mail.
    Please verify before logging in.
  </div>
<?php endif; ?>
  <h1>Future Letters ✉️</h1>
  <h2>Virtual Time Capsule</h2>

  <div class="tab-switch">
    <button class="active" id="login-tab" onclick="switchTab('login')">Login</button>
    <button id="register-tab" onclick="switchTab('register')">Register</button>
  </div>

  <!-- Login Form -->
  <form  action="../actions/login_process.php" method="POST" id="login-form">
    <input type="hidden" name="action" value="login">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button class="login-btn" type="submit">Login</button>
  </form>

  <!-- Register Form -->
  <form action="../actions/register_process.php" method="POST"
  id="register-form" style="display: none;">
    <input type="hidden" name="action" value="register">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Create Password" required>
    <button class="login-btn" type="submit">Register</button>
  </form>
  <?php if (isset($_SESSION['error'])): ?>
  <div style="background:#fdecea;color:#b71c1c;padding:12px 16px;margin:16px;border-radius:8px">
    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
  </div>
<?php endif; ?>

</div>

<script>
  const loginForm = document.getElementById("login-form");
  const registerForm = document.getElementById("register-form");
  const loginTab = document.getElementById("login-tab");
  const registerTab = document.getElementById("register-tab");

  function switchTab(tab) {
    if (tab === 'login') {
      loginForm.style.display = 'flex';
      registerForm.style.display = 'none';
      loginTab.classList.add('active');
      registerTab.classList.remove('active');
    } else {
      loginForm.style.display = 'none';
      registerForm.style.display = 'flex';
      loginTab.classList.remove('active');
      registerTab.classList.add('active');
    }
  }
</script>

</body>
</html>
