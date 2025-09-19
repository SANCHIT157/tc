<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Capsule | Future Letters</title>
<link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&display=swap" rel="stylesheet">
<style>
:root{
  --violet:#667eea; --indigo:#764ba2;
}
*{box-sizing:border-box;margin:0;padding:0}
body{
  font-family:'Segoe UI',sans-serif;
  background:linear-gradient(135deg,var(--violet),var(--indigo));
  min-height:100vh;display:flex;justify-content:center;align-items:flex-start;
  padding:40px 15px;color:#222
}
.capsule-card{
  width:100%;max-width:960px;background:#fff;border-radius:20px;
  box-shadow:0 10px 35px rgb(0 0 0 /.15);padding:40px
}
h1{font-size:30px;margin-bottom:25px;color:var(--violet);text-align:center}
label{display:block;font-weight:600;margin:1rem 0 .4rem}
input[type=text],input[type=datetime-local],select{
  width:100%;padding:13px 15px;border:1px solid #ccc;border-radius:9px;
  font-size:15px
}
.letter-area{
  width:100%; /* ⬅ wider */
  min-height:320px; /* ⬅ taller */
  background:#fafafa;border:1px solid #ddd;border-radius:12px;
  padding:20px;
  resize:vertical;
  font-family:'Patrick Hand',cursive;font-size:19px;line-height:1.55;
  background-image:linear-gradient(to bottom,rgba(0,0,0,.06) 1px,transparent 1px);
  background-size:100% 32px;
}
.row{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.media-box{
  position:relative; /* ⬅ needed so the file‑input stays inside */
  margin-top:1rem;padding:22px;border:2px dashed #c3c3c3;border-radius:12px;
  text-align:center;cursor:pointer;transition:border .25s ease
}
.media-box:hover{border-color:var(--violet)}
.media-box input[type=file]{
  position:absolute;top:0;left:0;width:100%;height:100%;
  opacity:0;cursor:pointer
}
.btn{
  margin-top:30px;padding:13px 30px;font-weight:600;border:none;
  border-radius:35px;font-size:16px;background:var(--violet);color:#fff;
  cursor:pointer;transition:background .25s ease
}
.btn:hover{background:#5a67d8}
@media(max-width:680px){.row{grid-template-columns:1fr}}
</style>
</head>


<body>

<div class="capsule-card">
  <h1>Compose Your Future Letter ✉️</h1>
  <?php if (isset($_SESSION['error'])): ?>
  <div style="background:#fdecea;color:#b71c1c;padding:12px;margin:12px 0;border-radius:6px">
    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
  </div>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
  <div style="background:#e6ffed;color:#1a7f37;padding:12px;margin:12px 0;border-radius:6px">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
  </div>
<?php endif; ?>

  <form action="../actions/create_capsule_process.php" method="POST" enctype="multipart/form-data">


    <label for="title">Subject / Title</label>
    <input type="text" id="title" name="title" placeholder="e.g., Dear Future Me" required>

    <label for="letter">Letter Content</label>
    <textarea id="letter" name="description" class="letter-area"
              placeholder="Write a heartfelt message to your future self..." required></textarea>

    <div class="row">
      <div>
        <label for="unlock_date">Unlock Date &amp; Time</label>
        <input type="datetime-local" id="unlock_date" name="unlock_date" required>

      </div>
      <div>
        <label for="visibility">Visibility</label>
        <select name="is_public" id="visibility">
          <option value="0">Private (only me)</option>
          <option value="1">Public when opened</option>
        </select>
      </div>
    </div>

    <label for="media">Optional Media</label>
    <div class="media-box" onclick="document.getElementById('media').click()">
      <p>Drag &amp; drop files here or click to browse</p>
      <input type="file" id="media" name="media_files[]"
             accept="image/*,audio/*,video/*" multiple>
    </div>
    <label for="recipients">Share with (e-mail, comma-separated)</label>
  <input type="text"
         id="recipients"
         name="recipients"
         placeholder="friend@example.com, mom@example.com">

    <button class="btn" type="submit">Save Capsule</button>
  </form>
</div>

<script>
// Visual drag‑over highlight
const box  = document.querySelector('.media-box');
const file = document.getElementById('media');
box.addEventListener('dragover', e=>{ e.preventDefault(); box.style.borderColor='#5a67d8';});
box.addEventListener('dragleave', ()=>{ box.style.borderColor='#c3c3c3';});
box.addEventListener('drop', ()=>{ box.style.borderColor='#c3c3c3';});
</script>

</body>
</html>
