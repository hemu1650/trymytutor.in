<?php
/**
 * Standalone WhatsApp Lead Auto Dispatcher Cronjob
 * 
 * Automatically scans recent unnotified student leads,
 * matches top filtered tutors based on subject/location/class,
 * and dispatches minimal info WhatsApp notifications on autopilot.
 *
 * Cron Schedule Recommendation: Every 5 or 10 minutes
 * CLI Command: php automation/whatsappLeadAutoDispatcherCronjob.php
 * Web URL: https://trymytutor.in/software/admin/whatsapp_auto/run
 */

define('CLI_CRON_RUN', true);

// Call internal CodeIgniter controller via HTTP or internal routing
$baseUrl = "http://localhost/trymytutor.in/software/admin/";
if (isset($_SERVER['HTTP_HOST'])) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $baseUrl = $protocol . $_SERVER['HTTP_HOST'] . "/software/admin/";
}

$url = $baseUrl . "whatsapp_auto/run?limit=10";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "[" . date('Y-m-d H:i:s') . "] WhatsApp Lead Auto-Dispatcher Cron executed.\n";
echo "HTTP Code: " . $http_code . "\n";
echo "Response: " . $response . "\n";
?>
