<?php
/**
 * WhatsApp messages through AiSensy's campaign API.
 *
 * Set up once (AiSensy dashboard):
 *  1. Create and get approved a "Utility" template, e.g. named new_website_lead, with exactly 5 variables:
 *       New website lead 🔔
 *       Name: {{1}}
 *       Mobile: {{2}}
 *       City: {{3}}
 *       Enquiry: {{4}}
 *       Details: {{5}}
 *       Please call within 10 minutes.
 *  2. Create an "API Campaign" that uses this template and note its campaign name.
 *  3. Copy the API key (Manage > API Key).
 *  4. In /manage/ > Business details, paste the API key and campaign name, and the team WhatsApp number(s).
 * Nothing is sent until both the key and the campaign name are set.
 */
require_once __DIR__ . '/config.php';

const AISENSY_ENDPOINT = 'https://backend.aisensy.com/campaign/t1/api/v2';

/** Send one approved-template message. Returns [bool ok, string diagnostic]. */
function ge_aisensy_send(string $campaign, string $destination, string $userName, array $params): array {
    $key = trim((string)site('aisensy_api_key'));
    if ($key === '' || $campaign === '') return [false, 'off'];
    $dest = preg_replace('/\D/', '', $destination);
    if (strlen($dest) === 10) $dest = '91' . $dest;
    if (!preg_match('/^\d{11,15}$/', $dest)) return [false, 'bad number'];
    $body = json_encode([
        'apiKey' => $key,
        'campaignName' => $campaign,
        'destination' => $dest,
        'userName' => mb_substr($userName !== '' ? $userName : 'Greenedge', 0, 60),
        'source' => 'website',
        // WhatsApp rejects empty, multi-line or very long template variables
        'templateParams' => array_map(fn($p) => mb_substr(trim(preg_replace('/\s+/', ' ', (string)$p)) ?: '-', 0, 200), array_values($params)),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if (function_exists('curl_init')) {
        $ch = curl_init(AISENSY_ENDPOINT);
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_TIMEOUT => 8, CURLOPT_CONNECTTIMEOUT => 4]);
        $res = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
    } else {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json\r\n", 'content' => $body, 'timeout' => 8, 'ignore_errors' => true]]);
        $res = @file_get_contents(AISENSY_ENDPOINT, false, $ctx);
        $code = isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m) ? (int)$m[1] : 0;
        $err = $res === false ? 'request failed' : '';
    }
    $ok = $code >= 200 && $code < 300;
    return [$ok, $ok ? 'sent' : 'HTTP ' . $code . ' ' . mb_substr($err ?: (string)$res, 0, 160)];
}

/** Alert the sales team about a new lead. $l = [name, phone, city, type, details] */
function ge_whatsapp_lead_alert(array $l): array {
    $campaign = trim((string)site('aisensy_lead_campaign'));
    if ($campaign === '' || trim((string)site('aisensy_api_key')) === '') return [false, 'off'];
    $to = array_filter(array_map('trim', explode(',', (string)site('lead_alert_whatsapp'))));
    if (!$to) $to = [BIZ_WHATSAPP];
    $out = [];
    foreach (array_slice($to, 0, 3) as $n) {
        [$ok, $d] = ge_aisensy_send($campaign, $n, 'Greenedge team', [$l['name'] ?? '', $l['phone'] ?? '', $l['city'] ?? '', $l['type'] ?? '', $l['details'] ?? '']);
        $out[] = substr(preg_replace('/\D/', '', $n), -4) . ':' . $d;
    }
    return [true, implode(';', $out)];
}
