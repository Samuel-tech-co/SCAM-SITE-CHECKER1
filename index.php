<?php
// Start session (optional, for future user status checks)
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WebGuard | Advanced Scam Detection</title>
  <!-- CSS Link -->
  <link rel="stylesheet" href="CSS/style.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Source+Code+Pro:wght@400;600&display=swap" rel="stylesheet"/>
  <!-- Favicon (optional) -->
  <link rel="icon" href="images/logo.png" type="image/png" />
</head>
<body class="home-body">

  <!-- Navigation Bar -->
  <nav class="navbar">
    <h2><a href="index.php" style="color: #4da6ff; text-decoration: none;">WebGuard</a></h2>
    <div class="nav-links">
      <a href="#about">About</a>
      <a href="#security">Security Tips</a>
      <a href="#how-it-works">How It Works</a>
      <?php if (isset($_SESSION['user'])): ?>
        <a href="dashboard.php" class="btn-nav">Dashboard</a>
      <?php else: ?>
        <a href="login.php" class="btn-nav">Login / Register</a>
      <?php endif; ?>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="hero">
    <div class="hero-content">
      <h1>🛡️ Stay Safe Online</h1>
      <p>WebGuard uses AI-powered threat detection to identify scam, phishing, and malicious websites in real time.</p>
      <?php if (isset($_SESSION['user'])): ?>
        <a href="dashboard.php" class="btn-primary">Go to Scanner →</a>
      <?php else: ?>
        <a href="login.php" class="btn-primary">Get Started →</a>
      <?php endif; ?>
    </div>
  </header>

  <!-- About Section -->
  <section id="about" class="section">
    <h3>🔍 What is WebGuard?</h3>
    <p>WebGuard is an advanced web application that helps users detect fraudulent websites using real-time analysis from Google Safe Browsing and intelligent rule-based scanning. Whether you're shopping, banking, or browsing, WebGuard keeps you protected.</p>
  </section>

  <!-- Security Tips Section -->
  <section id="security" class="section dark">
    <h3>🔐 Top 5 Online Security Tips</h3>
    <ol class="security-list">
      <li><strong>Always check for HTTPS</strong> – Look for the padlock icon in the address bar.</li>
      <li><strong>Never enter passwords on suspicious sites</strong> – Especially if the URL looks odd.</li>
      <li><strong>Use strong, unique passwords</strong> – Or better, use a password manager.</li>
      <li><strong>Enable 2FA</strong> – Two-factor authentication adds an extra layer of security.</li>
      <li><strong>Keep software updated</strong> – Outdated browsers are easy targets.</li>
    </ol>
  </section>

  <!-- How It Works Section -->
  <section id="how-it-works" class="section">
    <h3>⚙️ How WebGuard Works</h3>
    <p>When you submit a URL:</p>
    <ul class="tech-steps">
      <li>✅ We analyze the URL structure for red flags (e.g., IP in URL, long strings)</li>
      <li>✅ We query Google’s AI-powered Safe Browsing database</li>
      <li>✅ We return a real-time risk assessment: <strong>Safe, Suspicious, or Scam</strong></li>
    </ul>
    <p>No data is stored. No tracking. Just fast, secure protection.</p>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy; 2025 WebGuard Security. Made with 💙 for a safer web.</p>
  </footer>

</body>
</html>