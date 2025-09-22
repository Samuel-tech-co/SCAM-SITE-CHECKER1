<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login | WebGuard</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"/>
  <!-- Auth CSS -->
  <link rel="stylesheet" href="CSS/auth.css" />
  <!-- Favicon -->
  <link rel="icon" href="images/logo.png" type="image/png" />
</head>
<body>
  <div class="auth-container">
    <h1>🔐 Secure Login</h1>
    <p class="subtitle">Access your WebGuard dashboard</p>

    <form class="auth-form" id="loginForm">
      <input type="email" name="email" placeholder="Email Address" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Sign In</button>
    </form>

    <div class="links">
      <p><a href="register.php">Don’t have an account? Register here</a></p>
      <p><a href="#">Forgot your password?</a></p>
    </div>
  </div>

  <!-- AJAX Login Script -->
  <script>
    document.getElementById("loginForm").addEventListener("submit", async function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const data = {
        email: formData.get("email"),
        password: formData.get("password")
      };

      try {
        const res = await fetch("login_handler.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data)
        });

        const result = await res.json();
        alert(result.message);
        if (result.success) {
          setTimeout(() => window.location.href = "dashboard.php", 1000);
        }
      } catch (err) {
        alert("Network error. Please try again.");
        console.error(err);
      }
    });
  </script>
</body>
</html>