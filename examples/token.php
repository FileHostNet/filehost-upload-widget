<?php
/**
 * Your server's token endpoint for the upload widget. Keep the API key here, never in the page.
 * Add your own checks (signed-in user, rate limits) before handing out a token.
 */

$apiKey = getenv('FILEHOST_API_KEY');          // your FileHost.net API key
$folder = '';                                  // optional: folder id (fld_id) for these uploads

$url = 'https://filehost.net/api/upload/token?' . http_build_query(array_filter([
    'ttl' => 3600,
    'fld_id' => $folder,
]));
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $apiKey, 'Accept: application/json'],
]);
$body = curl_exec($ch);
$status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
curl_close($ch);
$json = json_decode((string) $body, true);

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($status !== 200 || !isset($json['result']['token'])) {
    http_response_code(502);
    echo json_encode(['error' => $json['msg'] ?? 'Could not get an upload token.']);
    exit;
}

// Only the token and the upload address go to the browser.
echo json_encode(['token' => $json['result']['token'], 'upload_url' => $json['result']['upload_url']]);
