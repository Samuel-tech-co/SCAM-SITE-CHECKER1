<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register | WebGuard</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"/>
  <!-- Auth CSS -->
  <link rel="stylesheet" href="CSS/auth.css" />
  <!-- Favicon -->
  <link rel="icon" href="images/logo.png" type="image/png" />
</head>
<body>
  <div class="auth-container">
    <h1>✅ Create Account</h1>
    <p class="subtitle">Join WebGuard for free — stay safe online</p>

    <form class="auth-form" id="registerForm">
      <input type="text" name="full_name" placeholder="Full Name" required />
      <input type="email" name="email" placeholder="Email Address" required />
      <input type="password" name="password" placeholder="Password (8+ characters)" required minlength="8" />
      <input type="password" name="confirm_password" placeholder="Confirm Password" required />
      <button type="submit">Register</button>
    </form>

    <div class="links">
      <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </div>

  <!-- AJAX Registration Script -->
  <script>
    document.getElementById("registerForm").addEventListener("submit", async function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      
      const password = formData.get("password");
      const confirm = formData.get("confirm_password");
      if (password !== confirm) {
        alert("Passwords do not match!");
        return;
      }

      const data = {
        full_name: formData.get("full_name"),
        email: formData.get("email"),
        password: password,
        confirm_password: confirm
      };

      try {
        const res = await fetch("register_handler.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data)
        });

        const result = await res.json();
        alert(result.message);
        if (result.success) {
          setTimeout(() => window.location.href = "login.php", 1000);
        }
      } catch (err) {
        alert("Network error. Please try again.");
        console.error(err);
      }
    });
  </script>
</body>
</html>