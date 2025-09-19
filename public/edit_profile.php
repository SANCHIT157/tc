<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, bio, timezone FROM users WHERE id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($name, $bio, $timezone);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Profile – Future Letters</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: sans-serif; background: #f3f3f3; padding: 40px; }
    .form-box {
      background: #fff; padding: 30px; max-width: 500px;
      margin: auto; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2 { margin-bottom: 20px; text-align: center; color: #667eea; }
    input, textarea, select {
      width: 100%; padding: 10px; margin-bottom: 15px;
      border: 1px solid #ccc; border-radius: 6px;
    }
    button {
      background: #667eea; color: #fff;
      padding: 10px 20px; border: none; border-radius: 6px;
      font-weight: bold; cursor: pointer;
    }
    button:hover { background: #5a67d8; }
  </style>
</head>
<body>

<div class="form-box">
  <h2>Edit Your Profile</h2>
  <form method="POST" action="update_profile.php">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

    <label>Bio</label>
    <textarea name="bio" rows="4"><?= htmlspecialchars($bio) ?></textarea>

    <label>Timezone</label>
    <input type="text" name="timezone" value="<?= htmlspecialchars($timezone) ?>" placeholder="Asia/Kolkata">

    <button type="submit">Save Changes</button>
  </form>
  <form action="update_profile.php" method="POST" enctype="multipart/form-data">
  <!-- Other input fields (name, bio, etc.) -->
  
  <label>Update Profile Picture:</label><br>
  <input type="file" name="profile_pic" accept="image/*"><br><br>

  <button type="submit">Update Profile</button>
</form>

</div>

</body>
</html>
