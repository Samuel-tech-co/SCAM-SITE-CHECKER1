<?php
// === FIX: Allow CORS for Chrome Extension ===
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Optional: Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}
// Replace with your real Google Safe Browsing API Key
$apiKey = "AIzaSyCh-FB-8jteZLwWJIJjJ1gBAQz29lQCn2o"; // ←← REPLACE THIS!

if ($_POST['url']) {
    $userUrl = trim($_POST['url']);

    // Validate URL
    if (!filter_var($userUrl, FILTER_VALIDATE_URL)) {
        echo json_encode(['result' => 'WARNING', 'message' => 'Invalid URL']);
        exit;
    }

    // Normalize URL to HTTPS if possible
    if (strpos($userUrl, 'https://') !== 0 && strpos($userUrl, 'http://') === 0) {
        $userUrl = str_replace('http://', 'https://', $userUrl);
    }

    // Build threat info
    $data = [
        "client" => [
            "clientId" => "webguard-checker",
            "clientVersion" => "1.0"
        ],
        "threatInfo" => [
            "threatTypes" => ["MALWARE", "SOCIAL_ENGINEERING", "UNWANTED_SOFTWARE", "POTENTIALLY_HARMFUL_APPLICATION"],
            "platformTypes" => ["ANY_PLATFORM"],
            "threatEntryTypes" => ["URL"],
            "threatEntries" => [["url" => $userUrl]]
        ]
    ];

    // Send to Google Safe Browsing API
    $options = [
        'http' => [
            'header' => "Content-Type: application/json\r\n",
            'method' => 'POST',
            'content' => json_encode($data)
        ]
    ];

    $context = stream_context_create($options);
    $url = "https://safebrowsing.googleapis.com/v4/threatMatches:find?key=" . $apiKey;
    
    $response = @file_get_contents($url, false, $context); // @ suppresses errors

    // Check if request failed
    if ($response === false || empty($response)) {
        echo json_encode(['result' => 'ERROR', 'message' => 'Failed to connect to security database. Try again.']);
        exit;
    }

    // Decode response
    $result = json_decode($response, true);

    // Check if any threat matches found
    if (isset($result['matches']) && count($result['matches']) > 0) {
        echo json_encode(['result' => 'DANGER', 'message' => 'This site is flagged as malicious.']);
    } else {
        echo json_encode(['result' => 'SAFE', 'message' => 'This site appears legitimate.']);
    }
} else {
    echo json_encode(['result' => 'WARNING', 'message' => 'No URL provided.']);
}
?>