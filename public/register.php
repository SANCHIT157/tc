<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Future Letters ✉️</title>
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

    .tab-switch a {
      flex: 1;
      text-decoration: none;
      padding: 10px 0;
      font-weight: bold;
      color: #333;
      background: #fff;
      z-index: 1;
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

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    button {
      background-color: #667eea;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background-color: #5a67d8;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h1>Future Letters ✉️</h1>
  <h2>Virtual Time Capsule</h2>

  <div class="tab-switch">
    <a href="login.php">Login</a>
    <a href="register.php" class="active">Register</a>
  </div>

  <form action="../actions/register_process.php" method="POST">

    <input type="hidden" name="action" value="register">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Create Password" required>
    <button type="submit">Register</button>
  </form>
  <?php if (isset($_SESSION['error'])): ?>
  <div style="background:#fdecea;color:#b71c1c;padding:12px 16px;margin:16px;border-radius:8px">
    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
  </div>
<?php endif; ?>

</div>

</body>
</html>
