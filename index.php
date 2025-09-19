
<?php
session_start();
require_once __DIR__ . '/includes/auth.php';   // adjust the path if needed

$createLink  = is_logged_in()
    ? 'public/create_capsule.php'
    : 'public/login.php?redirect=create_capsule';

$exploreLink = 'public/explore.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Future Letters – Virtual Time Capsule</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/main.css">

</head>
<script>
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const savedMode = localStorage.getItem('mode');
  const isDark = savedMode === 'dark' || (savedMode === null && prefersDark);

  if (isDark) {
    document.body.classList.add('dark');
  }

  function toggleMode() {
    const dark = document.body.classList.toggle('dark');
    localStorage.setItem('mode', dark ? 'dark' : 'light');
    document.querySelector('.mode-toggle').textContent = dark ? '☀️' : '🌙';
  }

  window.addEventListener('DOMContentLoaded', () => {
    document.querySelector('.mode-toggle').textContent =
      document.body.classList.contains('dark') ? '☀️' : '🌙';
  });
</script>

<body>

<!-- ========== HEADER ========== -->
<header class="site-header">
  <div class="brand">
    <img src="img/logo.jpg" alt="Future Letters logo" class="logo">
    <div class="titles">
      <h1>Future Letters</h1>
      <span class="caption"><h3>Virtual Time Capsule</h3></span>
    </div>
  </div>

  <nav class="auth-links">
    <a href="public/login.php" class="btn hollow">Login</a>
    <a href="public/register.php" class="btn solid">Register</a>
    <button class="mode-toggle" onclick="toggleMode()" title="Toggle light/dark mode">🌙</button>

  </nav>
</header>


<!-- ========== HERO ========== -->
<section class="hero reveal">
  <div class="hero-text">
    <h2>Send a letter to tomorrow 🚀</h2>
    <p>
      Future Letters lets you lock memories, messages and media inside a personal
      capsule that only opens on the date you choose. Keep it private, share it with
      friends, or release it to the world when the time is right.
    </p>
    <div style="margin-top: 2rem; display: flex; gap: 1rem;">
  <a href="<?= $createLink ?>"  class="btn hollow big">✉️ Create Your Capsule</a>
  <a href="<?= $exploreLink ?>" class="btn hollow big">Explore public capsules</a>
</div>



  </div>

  <div class="hero-art">
    <!-- Replace with your own graphic -->
    <img src="image0.png" alt="Illustration of a floating letter in space">
  </div>
</section>

<!-- ========== FEATURES ========== -->
<!-- ========== FEATURES ========== -->
<section class="features">
  <!-- Perfect timing -->
  <article class="feature-card reveal delay-1">
    <div class="media-wrapper">
      <img src="image.png" alt="Clock illustration" class="feat-img fallback">
    </div>
    <h3>Perfect timing</h3>
    <p>
      Choose an exact unlock moment – a year, a month, or even a minute
      in the future. Our server watches the clock so you don’t have to.
    </p>
  </article>

  <!-- Multimedia memories -->
  <article class="feature-card reveal delay-2">
    <div class="media-wrapper">
      <img src="image3.png" alt="Photo strip" class="feat-img fallback">
    </div>
    <h3>Multimedia memories</h3>
    <p>
      Attach images, videos or voice notes. Your story isn’t just text –
      capture every detail.
    </p>
  </article>

  <!-- Private or public -->
  <article class="feature-card reveal delay-3">
    <div class="media-wrapper">

      <img src="image2.png" alt="Lock icon" class="feat-img fallback">
    </div>
    <h3>Private or public</h3>
    <p>
      Keep a capsule just for you, share it with selected friends,
      or let anyone open it when the date arrives.
    </p>
  </article>
</section>

<!-- ========== FOOTER ========== -->
<footer class="site-footer">
  © <?php echo date('Y'); ?> Future Letters. Crafted with&nbsp;❤ & PHP.
</footer>

<script src="js/reveal.js"></script>
</body>
</html>
