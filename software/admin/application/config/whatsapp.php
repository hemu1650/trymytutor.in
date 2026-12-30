<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| WhatsApp Gateway & Webhook Configuration
|--------------------------------------------------------------------------
| Supported vendors: 'UltraMsg', 'TextMeBot', 'Custom'
|
| - UltraMsg: Uses instanceId + token (api.ultramsg.com)
| - TextMeBot: Uses apikey (api.textmebot.com)
| - Custom: Standard webhook / custom gateway URL
*/

// Active WhatsApp API vendor for outbound messages ('UltraMsg' or 'TextMeBot')
$config['whatsapp_vendor'] = 'TextMeBot';

// UltraMsg Credentials (can also be loaded from automation/config.properties)
$config['ultramsg_instance_id'] = 'instance76820';
$config['ultramsg_token'] = 'p9yx451hnuiflxl8';
$config['ultramsg_api_url'] = 'https://api.ultramsg.com/';

// TextMeBot Credentials
$config['textmebot_api_key'] = 'yyddf8KVjYoy';
$config['textmebot_api_url'] = 'http://api.textmebot.com/send.php';

// Webhook Security Token (optional verification for incoming webhooks)
$config['whatsapp_webhook_token'] = 'tmt_wa_webhook_token_2026';

// Auto-Reply when tutor replies INTERESTED
$config['whatsapp_auto_reply_enabled'] = true;
$config['whatsapp_auto_reply_text'] = "Thank you [TUTOR_NAME]! Your interest in Lead #[LEAD_ID] ([SUBJECT]) has been recorded in our system. Our team will contact you shortly.\n\n- TryMyTutor";

// Part 3 & 4: Payment Terms & Demo Scheduling Settings
$config['whatsapp_payment_terms'] = "1st Demo Class is Trial/Assessment.\nMonthly Fee / Payment Terms: Advance payment via UPI (GPay/Paytm: 9911699699) or Bank Transfer in favor of TryMyTutor / The Education Academy after demo confirmation.";
$config['whatsapp_auto_share_on_interest'] = false; // Set true to auto-share immediately on first tutor interest

// Log file for WhatsApp API transactions
$config['whatsapp_log_enabled'] = true;
$config['whatsapp_log_path'] = APPPATH . 'logs/whatsapp.log';

