document.getElementById("checkForm").addEventListener("submit", async function (e) {
  e.preventDefault();

  const urlInput = document.getElementById("urlInput").value.trim();
  const resultDiv = document.getElementById("result");

  // Reset result
  resultDiv.className = "result";
  resultDiv.textContent = "🔍 Analyzing...";
  resultDiv.classList.add("show");

  try {
    const response = await fetch("check-scam.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "url=" + encodeURIComponent(urlInput),
    });

    const data = await response.text();

    if (data.includes("SAFE")) {
      resultDiv.className = "result safe show";
      resultDiv.innerHTML = "✅ <strong>Safe:</strong> This site appears legitimate.";
    } else if (data.includes("WARNING")) {
      resultDiv.className = "result warning show";
      resultDiv.innerHTML = "⚠️ <strong>Suspicious:</strong> This site shows some red flags.";
    } else if (data.includes("DANGER")) {
      resultDiv.className = "result danger show";
      resultDiv.innerHTML = "🚨 <strong>Scam Detected:</strong> This site is likely malicious!";
    } else {
      resultDiv.className = "result warning show";
      resultDiv.innerHTML = "❓ <strong>Unknown:</strong> Could not analyze this URL.";
    }
  } catch (error) {
    resultDiv.className = "result danger show";
    resultDiv.innerHTML = "❌ <strong>Error:</strong> Unable to connect to scanner.";
    console.error(error);
  }
  resultDiv.innerHTML = "🔍 Scanning with Google... <span class='loading'></span>";
});