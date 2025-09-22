<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$apiKey = "7ee69a71f400485092c7534b56b9163cfec0d479476d170740750e0dd1fd3806"; // ←← REPLACE THIS!

if (!isset($_POST['url'])) {
    echo json_encode(['result' => 'WARNING', 'message' => 'No URL provided']);
    exit;
}

$url = trim($_POST['url']);

// Validate URL
if (!filter_var($url, FILTER_VALIDATE_URL)) {
    echo json_encode(['result' => 'WARNING', 'message' => 'Invalid URL']);
    exit;
}

// Encode URL for VirusTotal
$scanUrl = urlencode(base64_encode($url));

// API endpoint
$apiUrl = "https://www.virustotal.com/api/v3/urls";

// Send URL to VirusTotal (submit for analysis)
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "x-apikey: $apiKey"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['url' => $url]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200 && $httpCode !== 201) {
    echo json_encode(['result' => 'ERROR', 'message' => 'VirusTotal: Request failed or API limit reached']);
    exit;
}

$result = json_decode($response, true);

// Extract the analysis ID to fetch results
$analysisId = $result['data']['id'] ?? null;
if (!$analysisId) {
    echo json_encode(['result' => 'WARNING', 'message' => 'Could not submit URL to VirusTotal']);
    exit;
}

// Now fetch the scan results
sleep(3); // Wait 3 seconds (VirusTotal needs time)
$reportUrl = "https://www.virustotal.com/api/v3/analyses/$analysisId";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $reportUrl);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["x-apikey: $apiKey"]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$reportResponse = curl_exec($ch);
curl_close($ch);

$report = json_decode($reportResponse, true);

if (isset($report['data']['attributes']['stats'])) {
    $stats = $report['data']['attributes']['stats'];
    $malicious = $stats['malicious'] ?? 0;
    $total = array_sum($stats);

    if ($malicious > 0) {
        echo json_encode([
            'result' => 'DANGER',
            'message' => "Flagged by $malicious/$total security vendors as malicious."
        ]);
    } elseif ($malicious == 0 && $total > 0) {
        echo json_encode([
            'result' => 'SAFE',
            'message' => "Scanned by $total engines: no threats found."
        ]);
    } else {
        echo json_encode([
            'result' => 'WARNING',
            'message' => "No data available from VirusTotal."
        ]);
    }
} else {
    echo json_encode([
        'result' => 'WARNING',
        'message' => 'Could not retrieve scan results.'
    ]);
}
?>