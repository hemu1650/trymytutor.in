<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Whatsapp_service {

    protected $ci;
    protected $vendor;
    protected $ultramsg_instance_id;
    protected $ultramsg_token;
    protected $ultramsg_api_url;
    protected $textmebot_api_key;
    protected $textmebot_api_url;
    protected $auto_reply_enabled;
    protected $auto_reply_text;
    protected $log_enabled;
    protected $log_path;

    public function __construct() {
        $this->ci =& get_instance();
        $this->ci->config->load('whatsapp', TRUE);

        $wa_cfg = $this->ci->config->item('whatsapp');

        // Check if automation/config.properties exists and has override settings
        $automation_cfg_path = FCPATH . '../../automation/config.properties';
        if (file_exists($automation_cfg_path)) {
            $parsed = @parse_ini_file($automation_cfg_path);
            if (!empty($parsed)) {
                if (!empty($parsed['message.vendor'])) {
                    $wa_cfg['whatsapp_vendor'] = $parsed['message.vendor'];
                }
                if (!empty($parsed['ultraMsg.tutor.apiKey'])) {
                    $wa_cfg['ultramsg_token'] = $parsed['ultraMsg.tutor.apiKey'];
                }
                if (!empty($parsed['ultraMsg.tutor.instanceId'])) {
                    $wa_cfg['ultramsg_instance_id'] = $parsed['ultraMsg.tutor.instanceId'];
                }
                if (!empty($parsed['textmebot.tutor.apiKey'])) {
                    $wa_cfg['textmebot_api_key'] = $parsed['textmebot.tutor.apiKey'];
                }
            }
        }

        $this->vendor = !empty($wa_cfg['whatsapp_vendor']) ? $wa_cfg['whatsapp_vendor'] : 'UltraMsg';
        $this->ultramsg_instance_id = !empty($wa_cfg['ultramsg_instance_id']) ? $wa_cfg['ultramsg_instance_id'] : 'instance76820';
        $this->ultramsg_token = !empty($wa_cfg['ultramsg_token']) ? $wa_cfg['ultramsg_token'] : 'p9yx451hnuiflxl8';
        $this->ultramsg_api_url = !empty($wa_cfg['ultramsg_api_url']) ? rtrim($wa_cfg['ultramsg_api_url'], '/') . '/' : 'https://api.ultramsg.com/';
        $this->textmebot_api_key = !empty($wa_cfg['textmebot_api_key']) ? $wa_cfg['textmebot_api_key'] : 'yyddf8KVjYoy';
        $this->textmebot_api_url = !empty($wa_cfg['textmebot_api_url']) ? $wa_cfg['textmebot_api_url'] : 'http://api.textmebot.com/send.php';
        $this->auto_reply_enabled = isset($wa_cfg['whatsapp_auto_reply_enabled']) ? (bool)$wa_cfg['whatsapp_auto_reply_enabled'] : true;
        $this->auto_reply_text = !empty($wa_cfg['whatsapp_auto_reply_text']) ? $wa_cfg['whatsapp_auto_reply_text'] : '';
        $this->log_enabled = isset($wa_cfg['whatsapp_log_enabled']) ? (bool)$wa_cfg['whatsapp_log_enabled'] : true;
        $this->log_path = !empty($wa_cfg['whatsapp_log_path']) ? $wa_cfg['whatsapp_log_path'] : APPPATH . 'logs/whatsapp.log';
    }

    public function get_active_vendor() {
        return $this->vendor;
    }

    public function format_mobile($rawMobile) {
        if (empty($rawMobile)) return '';
        $digits = preg_replace('/\D/', '', (string)$rawMobile);
        if (strlen($digits) == 10) {
            return '91' . $digits;
        } else if (strlen($digits) == 11 && substr($digits, 0, 1) === '0') {
            return '91' . substr($digits, 1);
        } else if (strlen($digits) == 12 && substr($digits, 0, 2) === '91') {
            return $digits;
        } else if (strlen($digits) > 10) {
            return $digits;
        }
        return '91' . $digits;
    }

    /**
     * Send WhatsApp Message via active vendor API
     *
     * @param string $to Recipient phone number
     * @param string $message Message body
     * @return array Result array with status, message_id, error, vendor
     */
    public function send_message($to, $message) {
        $formatted_to = $this->format_mobile($to);
        if (empty($formatted_to) || strlen($formatted_to) < 10) {
            return array(
                'success' => false,
                'error' => 'Invalid mobile number: ' . $to,
                'vendor' => $this->vendor
            );
        }

        if (strcasecmp($this->vendor, 'TextMeBot') === 0) {
            return $this->_send_via_textmebot($formatted_to, $message);
        } else {
            return $this->_send_via_ultramsg($formatted_to, $message);
        }
    }

    protected function _send_via_ultramsg($to, $message) {
        $url = $this->ultramsg_api_url . $this->ultramsg_instance_id . "/messages/chat";
        $params = array(
            'token' => $this->ultramsg_token,
            'to' => $to,
            'body' => $message,
            'priority' => '1'
        );

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_HTTPHEADER => array("content-type: application/x-www-form-urlencoded")
        ));

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        $this->_log("OUTBOUND UltraMsg to {$to} [HTTP {$http_code}]: " . ($err ?: $response));

        if ($err) {
            return array(
                'success' => false,
                'error' => 'cURL Error: ' . $err,
                'vendor' => 'UltraMsg',
                'http_code' => $http_code
            );
        }

        $json = @json_decode($response, true);
        if (is_array($json)) {
            if (!empty($json['sent']) && ($json['sent'] === 'true' || $json['sent'] === true || !empty($json['id']))) {
                return array(
                    'success' => true,
                    'message_id' => !empty($json['id']) ? $json['id'] : '',
                    'vendor' => 'UltraMsg',
                    'raw' => $json
                );
            }
            if (!empty($json['error'])) {
                $err_msg = is_array($json['error']) ? json_encode($json['error']) : $json['error'];
                return array(
                    'success' => false,
                    'error' => $err_msg,
                    'vendor' => 'UltraMsg',
                    'raw' => $json
                );
            }
        }

        if ($http_code >= 200 && $http_code < 300) {
            return array(
                'success' => true,
                'message_id' => 'OK',
                'vendor' => 'UltraMsg',
                'response' => $response
            );
        }

        return array(
            'success' => false,
            'error' => 'API Error (HTTP ' . $http_code . '): ' . substr(strip_tags($response), 0, 150),
            'vendor' => 'UltraMsg',
            'http_code' => $http_code
        );
    }

    protected function _send_via_textmebot($to, $message) {
        // Respect TextMeBot 1 message per 5+ seconds rate limit (7s after previous send completes)
        $lock_file = dirname($this->log_path) . '/textmebot_last_send.txt';
        if (file_exists($lock_file)) {
            $last_ts = (int)@file_get_contents($lock_file);
            $elapsed = time() - $last_ts;
            if ($elapsed >= 0 && $elapsed < 7) {
                sleep(7 - $elapsed);
            }
        }

        $encodedMessage = urlencode($message);
        $finalMessage = str_replace("%5Cn", "%0A", $encodedMessage);
        $url = $this->textmebot_api_url . "?recipient=" . $to . "&apikey=" . $this->textmebot_api_key . "&text=" . $finalMessage;

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0
        ));

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        @file_put_contents($lock_file, (string)time());

        $this->_log("OUTBOUND TextMeBot to {$to} [HTTP {$http_code}]: " . ($err ?: $response));

        if ($err) {
            return array(
                'success' => false,
                'error' => 'cURL Error: ' . $err,
                'vendor' => 'TextMeBot',
                'http_code' => $http_code
            );
        }

        if (stripos($response, 'Trial period is over') !== false) {
            return array(
                'success' => false,
                'error' => 'TextMeBot subscription expired (Trial period is over).',
                'vendor' => 'TextMeBot',
                'http_code' => $http_code
            );
        }

        if (stripos($response, 'Invalid API') !== false || stripos($response, 'Result: <b>Error') !== false || stripos($response, 'Result: <b>Failed') !== false || stripos($response, 'Too many requests') !== false) {
            return array(
                'success' => false,
                'error' => trim(strip_tags($response)),
                'vendor' => 'TextMeBot',
                'http_code' => $http_code
            );
        }

        if ($http_code >= 200 && $http_code < 300) {
            return array(
                'success' => true,
                'message_id' => 'OK',
                'vendor' => 'TextMeBot',
                'response' => $response
            );
        }

        return array(
            'success' => false,
            'error' => 'API Error (HTTP ' . $http_code . '): ' . substr(strip_tags($response), 0, 150),
            'vendor' => 'TextMeBot',
            'http_code' => $http_code
        );
    }

    /**
     * Send auto-acknowledgment reply to tutor when they reply INTERESTED
     */
    public function send_interested_acknowledgment($tutor_mobile, $tutor_name, $lead_id, $subject) {
        if (!$this->auto_reply_enabled) {
            return false;
        }

        $reply = $this->auto_reply_text;
        $reply = str_replace('[TUTOR_NAME]', $tutor_name, $reply);
        $reply = str_replace('[LEAD_ID]', $lead_id, $reply);
        $reply = str_replace('[SUBJECT]', $subject ?: 'Tuition', $reply);

        return $this->send_message($tutor_mobile, $reply);
    }

    /**
     * Log transaction to log file
     */
    protected function _log($message) {
        if (!$this->log_enabled) return;
        $dir = dirname($this->log_path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        $line = "[" . date('Y-m-d H:i:s') . "] " . $message . PHP_EOL;
        @file_put_contents($this->log_path, $line, FILE_APPEND);
    }
}

