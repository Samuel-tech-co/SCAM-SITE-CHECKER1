<?php
session_start();
// 🔒 Prevent access if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WebGuard Scanner</title>
  <link rel="stylesheet" href="CSS/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <script src="script.js" defer></script>
</head>
<body>
  <div class="container">
    <header>
      <h1>🛡️ WebGuard Scanner</h1>
      <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user']['name']); ?></strong> | <a href="logout.php" style="color:#ff6b6b; font-size:0.9rem;">Logout</a></p>
    </header>

    <form id="checkForm">
      <input 
        type="text" 
        id="urlInput" 
        placeholder="Enter website URL (e.g., https://example.com)" 
        required 
      />
      <button type="submit">🔍 Scan Now</button>
    </form>
<a href="chat-scan.html" style="color:#4da6ff; font-size:0.9rem; margin-top:10px; display:block;">
  🔍 Scan a chat message instead?
</a>
    <div id="result" class="result"></div>
  </div>
</body>
<script>
document.getElementById("checkForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const urlInput = document.getElementById("urlInput").value.trim();
    const resultDiv = document.getElementById("result");

    resultDiv.className = "result";
    resultDiv.textContent = "🔍 Scanning with Google...";
    resultDiv.classList.add("show");

    try {
        // Step 1: Check Google Safe Browsing
        let response = await fetch("check-scam.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "url=" + encodeURIComponent(urlInput),
        });

        let data = await response.json();

        if (data.result === "DANGER") {
            resultDiv.className = "result danger show";
            resultDiv.innerHTML = "<strong>🚨 Scam Detected:</strong> Flagged by Google Safe Browsing.";
            return;
        }

        // Step 2: Only check VirusTotal if Google says SAFE or ERROR
        resultDiv.textContent = "🔍 Checking VirusTotal...";
        response = await fetch("virusTotalCheck.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "url=" + encodeURIComponent(urlInput),
        });

        data = await response.json();

        if (data.result === "DANGER") {
            resultDiv.className = "result danger show";
            resultDiv.innerHTML = `<strong>🚨 Scam Detected:</strong> ${data.message}`;
        } else if (data.result === "SAFE") {
            resultDiv.className = "result safe show";
            resultDiv.innerHTML = `<strong>✅ Safe:</strong> ${data.message}`;
        } else {
            // Show only if there's an actual problem
            resultDiv.className = "result warning show";
            resultDiv.innerHTML = `<strong>⚠️ Limited Info:</strong> ${data.message}<br>Considered safe for now.`;
        }

    } catch (error) {
        resultDiv.className = "result danger show";
        resultDiv.innerHTML = "<strong>❌ Error:</strong> Could not connect to security services.";
        console.error(error);
    }
});
</script>
</html>