<?php
// fetch_repo.php
header('Content-Type: application/json; charset=utf-8');

// Read the username from config.json
$configFile = __DIR__ . '/config.json';
$user = null;
if (file_exists($configFile)) {
    $config = json_decode(file_get_contents($configFile), true);
    $user = $config['username'] ?? null;
}

if (!$user) {
    http_response_code(400);
    exit(json_encode(['error' => 'No username configured. Please add it in the UI.']));
}

$url  = "https://api.github.com/users/{$user}/repos?per_page=100&sort=full_name";

$repos_data = [];
$page  = 0;
$maxPages = 30;

while ($url && $page < $maxPages) {
    $page++;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_HEADER => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/vnd.github+json',
            'User-Agent: fossFriend-scan',
        ],
    ]);

    $response = curl_exec($ch);
    $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err      = curl_error($ch);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);

    if ($response === false) {
        http_response_code(500);
        exit(json_encode(['error' => "cURL error: {$err}"]));
    }
    if ($status !== 200) {
        http_response_code(502);
        exit(json_encode(['error' => "GitHub returned HTTP {$status}"]));
    }

    $headers = substr($response, 0, $headerSize);
    $body    = substr($response, $headerSize);

    $repos = json_decode($body, true);
    if (!is_array($repos)) {
        http_response_code(500);
        exit(json_encode(['error' => 'Could not decode GitHub JSON.']));
    }

    // Capture name AND description
    foreach ($repos as $repo) {
        if (isset($repo['name'])) {
            $repos_data[] = [
                'name' => $repo['name'],
                'desc' => $repo['description'] ?? ''
            ];
        }
    }

    $url = null;
    if (preg_match_all('/^Link:\s*(.+)$/mi', $headers, $m)) {
        foreach ($m[1] as $line) {
            foreach (explode(',', $line) as $part) {
                if (preg_match('/<([^>]+)>\s*;\s*rel="next"/', $part, $mm)) {
                    $url = $mm[1];
                    break 2;
                }
            }
        }
    }
}

if (!$repos_data) {
    http_response_code(502);
    exit(json_encode(['error' => 'No repos returned from GitHub.']));
}

// Sort by name to keep it tidy
usort($repos_data, function($a, $b) { return strnatcasecmp($a['name'], $b['name']); });

$json = json_encode($repos_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
if (file_put_contents(__DIR__ . '/gh.json', $json) === false) {
    http_response_code(500);
    exit(json_encode(['error' => 'Could not write gh.json']));
}

echo $json;