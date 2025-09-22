<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$url = $data['url'] ?? '';

if (empty($url)) {
    echo json_encode(['error' => 'No URL provided']);
    exit;
}

// Rule-based checks (instead of ML)
function isScamSite($url) {
    // 1. Check if URL is too long (common in phishing)
    if (strlen($url) > 100) return true;

    // 2. Check for suspicious keywords (e.g., "login", "paypal")
    $suspiciousKeywords = ['login', 'account', 'verify', 'paypal', 'bank'];
    foreach ($suspiciousKeywords as $keyword) {
        if (stripos($url, $keyword) !== false) return true;
    }

    // 3. Check if HTTPS is missing (insecure)
    if (strpos($url, 'https://') === false) return true;
 
    // 4. Check domain age (if possible via WHOIS API)
    // (This would require an external API call)

    return false;
}

$isScam = isScamSite($url);
echo json_encode(['isScam' => $isScam]);

function checkWithGoogleSafeBrowsing($url) {
    $apiKey = "AIzaSyCh-FB-8jteZLwWJIJjJ1gBAQz29lQCn2o";
    $apiUrl = "https://safebrowsing.googleapis.com/v4/threatMatches:find";
    
    $data = [
        "client" => ["clientId" => "your-app", "clientVersion" => "1.0"],
        "threatInfo" => [
            "threatTypes" => ["MALWARE", "SOCIAL_ENGINEERING"],
            "platformTypes" => ["ANY_PLATFORM"],
            "threatEntryTypes" => ["URL"],
            "threatEntries" => [["url" => $url]]
        ]
    ];
    
    $options = [
        "http" => [
            "header" => "Content-Type: application/json\r\n",
            "method" => "POST",
            "content" => json_encode($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $result = file_get_contents("$apiUrl?key=$apiKey", false, $context);
    return json_decode($result, true);
}
?>