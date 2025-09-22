<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// Your APIs
$googleApiKey = "AIzaSyCh-FB-8jteZLwWJIJjJ1gBAQz29lQCn2o"; // ← Replace
$virusTotalApiKey = "7ee69a71f400485092c7534b56b9163cfec0d479476d170740750e0dd1fd3806"; // ← Replace

$message = $_POST['message'] ?? '';

if (empty($message)) {
    echo json_encode(['error' => 'No message provided']);
    exit;
}

// Step 1: Extract all URLs from text
preg_match_all('/https?:\/\/([^\s]+)/i', $message, $matches);
$urls = array_unique($matches[0]); // Remove duplicates

if (empty($urls)) {
    echo json_encode(['links' => [], 'message' => 'No URLs found']);
    exit;
}

$results = [];

foreach ($urls as $url) {
    // Clean URL (remove trailing punctuation)
    $cleanUrl = rtrim($url, ',.:;!?)]');

    // First: Google Safe Browsing Check
    $data = [
        "client" => ["clientId" => "webguard-chat", "clientVersion" => "1.0"],
        "threatInfo" => [
            "threatTypes" => ["MALWARE", "SOCIAL_ENGINEERING", "UNWANTED_SOFTWARE"],
            "platformTypes" => ["ANY_PLATFORM"],
            "threatEntryTypes" => ["URL"],
            "threatEntries" => [["url" => $cleanUrl]]
        ]
    ];

    $options = [
        'http' => [
            'header' => "Content-Type: application/json\r\n",
            'method' => 'POST',
            'content' => json_encode($data)
        ]
    ];
    $context = stream_context_create($options);
    $response = @file_get_contents("https://safebrowsing.googleapis.com/v4/threatMatches:find?key=" . $googleApiKey, false, $context);

    if ($response && strlen($response) > 5) {
        $results[] = [
            'url' => $cleanUrl,
            'result' => 'DANGER',
            'message' => 'Flagged by Google as phishing/malware.'
        ];
        continue;
    }

    // Second: VirusTotal Fallback (optional)
    sleep(1); // Avoid rate limit
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://www.virustotal.com/api/v3/urls/" . urlencode(base64_encode($cleanUrl)));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["x-apikey: $virusTotalApiKey"]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $vtResponse = curl_exec($ch);
    curl_close($ch);

    $report = json_decode($vtResponse, true);
    if (isset($report['data']['attributes']['stats']['malicious'])) {
        $malicious = $report['data']['attributes']['stats']['malicious'];
        if ($malicious > 0) {
            $results[] = [
                'url' => $cleanUrl,
                'result' => 'DANGER',
                'message' => "Flagged by $malicious antivirus engines."
            ];
            continue;
        }
    }

    // Default: Safe
    $results[] = [
        'url' => $cleanUrl,
        'result' => 'SAFE',
        'message' => 'No threats detected.'
    ];
}

echo json_encode(['links' => $results]);
?>