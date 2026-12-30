<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Whatsapp_webhook extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Calcutta');
        $this->load->model('Lead');
        $this->load->model('Tutor_model');
        $this->load->model('Lead_assignment');
        $this->load->library('whatsapp_service');
    }

    /**
     * Webhook Endpoint: Receives incoming messages from WhatsApp API
     * URL: https://trymytutor.in/software/admin/whatsapp_webhook
     */
    public function index() {
        $raw_input = file_get_contents('php://input');
        $json = @json_decode($raw_input, true);

        $from = '';
        $body = '';
        $lead_id = 0;

        // 1. Check UltraMsg webhook format
        if (!empty($json) && !empty($json['data'])) {
            $from = !empty($json['data']['from']) ? $json['data']['from'] : '';
            $body = !empty($json['data']['body']) ? $json['data']['body'] : '';
            
            // If message is outbound from me, ignore to prevent infinite loop
            if (!empty($json['data']['fromMe']) && ($json['data']['fromMe'] === true || $json['data']['fromMe'] === 'true')) {
                echo json_encode(array('status' => 'ignored', 'reason' => 'outbound_message'));
                exit;
            }
        }

        // 2. Check Standard POST parameters
        if (empty($from)) {
            $from = $this->input->post('from') ?: $this->input->post('phone') ?: $this->input->post('sender') ?: $this->input->post('mobile');
        }
        if (empty($body)) {
            $body = $this->input->post('body') ?: $this->input->post('message') ?: $this->input->post('text');
        }
        if (empty($lead_id)) {
            $lead_id = intval($this->input->post('lead_id'));
        }

        // 3. Check GET parameters (for testing or query-based webhooks)
        if (empty($from)) {
            $from = $this->input->get('from') ?: $this->input->get('phone') ?: $this->input->get('sender') ?: $this->input->get('mobile');
        }
        if (empty($body)) {
            $body = $this->input->get('body') ?: $this->input->get('message') ?: $this->input->get('text');
        }
        if (empty($lead_id)) {
            $lead_id = intval($this->input->get('lead_id'));
        }

        $this->_log("INCOMING Webhook received: From [{$from}] Body [{$body}] Raw: " . substr($raw_input, 0, 300));

        if (empty($from) && empty($body)) {
            echo json_encode(array(
                'status' => 'active',
                'service' => 'TryMyTutor WhatsApp Webhook Receiver',
                'timestamp' => date('Y-m-d H:i:s'),
                'instruction' => 'Send incoming POST/GET with from and body parameters'
            ));
            exit;
        }

        // 4. Clean and normalize sender mobile number
        $digits = preg_replace('/\D/', '', (string)$from);
        $mobile10 = substr($digits, -10);

        if (strlen($mobile10) < 10) {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid phone number format: ' . $from));
            exit;
        }

        // 5. Match Tutor by mobile number
        $tutor = $this->db->query("SELECT * FROM tutors WHERE mobile LIKE '%{$mobile10}%' OR alternate_mobile LIKE '%{$mobile10}%' OR alternate_mobile_2 LIKE '%{$mobile10}%' LIMIT 1")->row();

        $tutor_id = 0;
        $tutor_name = 'Tutor (' . $mobile10 . ')';
        $tutor_mobile = $mobile10;

        if ($tutor) {
            $tutor_id = intval($tutor->tutor_id);
            $tutor_name = $tutor->name;
            $tutor_mobile = $tutor->mobile;
        }

        // 6. Detect Interest Intent
        $is_interested = false;
        $clean_body = strtolower(trim((string)$body));
        $interested_keywords = array('interested', 'intrested', 'interest', 'yes', 'available', 'ready', 'agree', 'haan', 'ha', 'confirm', 'ok', 'accept', 'in');

        foreach ($interested_keywords as $kw) {
            if (preg_match('/\b' . preg_quote($kw, '/') . '\b/i', $clean_body)) {
                $is_interested = true;
                break;
            }
        }

        // 7. Extract Lead ID if not already provided
        if (empty($lead_id)) {
            if (preg_match('/(?:#|lead\s*:?\s*|ref\s*:?\s*)([0-9]{1,8})\b/i', $body, $matches)) {
                $lead_id = intval($matches[1]);
            } elseif (preg_match('/\b([0-9]{4,8})\b/', $body, $matches)) {
                $lead_id = intval($matches[1]);
            }
        }

        // 7B. Check if sender is a STUDENT replying with their preferred Demo Class time (PART-4)
        $student_lead = null;
        if (!empty($lead_id)) {
            $student_lead = $this->db->query("SELECT * FROM leads WHERE lead_id = {$lead_id} AND (mobile LIKE '%{$mobile10}%' OR alternate_mobile LIKE '%{$mobile10}%') LIMIT 1")->row();
        } else {
            $student_lead = $this->db->query("SELECT L.* FROM leads L
                INNER JOIN lead_assignments LA ON LA.lead_id = L.lead_id
                WHERE (L.mobile LIKE '%{$mobile10}%' OR L.alternate_mobile LIKE '%{$mobile10}%') AND LA.status = 23
                ORDER BY L.lead_id DESC LIMIT 1")->row();
            if ($student_lead) {
                $lead_id = intval($student_lead->lead_id);
            }
        }

        $is_student_demo_msg = ($student_lead && (!$tutor || (stripos($clean_body, 'demo') !== false && stripos($clean_body, 'confirm demo') === false)));
        if ($is_student_demo_msg) {
            $this->load->library('whatsapp_auto_matcher');
            $demo_res = $this->whatsapp_auto_matcher->schedule_demo_and_notify_tutor($lead_id, trim($body));
            if ($demo_res['status'] === 'success') {
                $student_ack = "Thank you! Your preferred demo time (\"{$body}\") for Lead #{$lead_id} has been sent to Tutor {$demo_res['tutor_name']}. We will confirm their availability shortly.\n\n- TryMyTutor";
                $this->whatsapp_service->send_message($student_lead->mobile, $student_ack);
                $this->_log("PART-4 DEMO SCHEDULED: Student {$mobile10} requested '{$body}' for Lead #{$lead_id}. Tutor {$demo_res['tutor_name']} notified.");
            }
            echo json_encode(array(
                'status' => $demo_res['status'],
                'action' => 'demo_requested_tutor_notified',
                'lead_id' => $lead_id,
                'tutor_name' => $demo_res['tutor_name'] ?? '',
                'preferred_time' => $body,
                'message' => $demo_res['message']
            ));
            exit;
        }

        // If lead_id still not found for tutor, check the most recent lead notified to this tutor
        if (empty($lead_id)) {
            $last_assign_sql = "SELECT lead_id FROM lead_assignments WHERE (tutor_id = '{$tutor_id}' OR reply_from LIKE '%{$mobile10}%') ORDER BY assignment_id DESC LIMIT 1";
            $last_assign = $this->db->query($last_assign_sql)->row();
            if ($last_assign && !empty($last_assign->lead_id)) {
                $lead_id = intval($last_assign->lead_id);
            }
        }

        // 7C. Check if Tutor is confirming a Demo Class Request (status 24 -> status 25) (PART-4)
        if ($tutor_id > 0 && $lead_id > 0 && ($is_interested || stripos($clean_body, 'confirm') !== false)) {
            $demo_pending = $this->db->get_where('lead_assignments', array('lead_id' => $lead_id, 'tutor_id' => $tutor_id, 'status' => 24))->row();
            if ($demo_pending) {
                $lead = $this->db->get_where('leads', array('lead_id' => $lead_id))->row();
                $report_notes = $demo_pending->report . ' | Tutor Confirmed Demo on ' . date('d-M-Y H:i') . ': "' . substr(strip_tags($body), 0, 100) . '"';
                $this->Lead_assignment->update_assignment($demo_pending->assignment_id, array(
                    'status' => 25, // 25 = Demo Confirmed by Tutor
                    'report' => $report_notes,
                    'assignment_dt' => time()
                ));

                if ($lead && !empty($lead->mobile)) {
                    $stu_msg = "✅ *DEMO CLASS CONFIRMED!* (Lead #{$lead_id})\nTutor *{$tutor_name}* has confirmed availability for your demo session. For any help, contact TryMyTutor.";
                    $this->whatsapp_service->send_message($lead->mobile, $stu_msg);
                }
                $this->whatsapp_service->send_message($tutor_mobile, "Thank you {$tutor_name}! Your demo confirmation for Lead #{$lead_id} has been shared with the student.");
                $this->_log("PART-4 DEMO CONFIRMED: Tutor {$tutor_name} confirmed demo for Lead #{$lead_id}");

                echo json_encode(array(
                    'status' => 'success',
                    'action' => 'demo_confirmed_by_tutor',
                    'lead_id' => $lead_id,
                    'tutor_id' => $tutor_id,
                    'tutor_name' => $tutor_name,
                    'status_code' => 25,
                    'status_label' => 'Demo Confirmed by Tutor',
                    'message' => 'Demo confirmed by tutor and student notified via WhatsApp.'
                ));
                exit;
            }
        }

        // 8. If tutor expressed interest and we have a Lead ID, mark them in CRM!
        if ($is_interested && $lead_id > 0) {
            // Verify that the lead actually exists
            $lead = $this->db->get_where('leads', array('lead_id' => $lead_id))->row();
            if ($lead) {
                // Check if lead assignment already exists
                $existing_assign = null;
                if ($tutor_id > 0) {
                    $existing_assign = $this->db->get_where('lead_assignments', array('lead_id' => $lead_id, 'tutor_id' => $tutor_id))->row();
                }
                if (!$existing_assign) {
                    $existing_assign = $this->db->query("SELECT * FROM lead_assignments WHERE lead_id = '{$lead_id}' AND reply_from LIKE '%{$mobile10}%' LIMIT 1")->row();
                }

                $reply_notes = 'Interested via WhatsApp: "' . substr(strip_tags($body), 0, 250) . '" on ' . date('d-M-Y H:i');
                $assignment_data = array(
                    'lead_id' => $lead_id,
                    'tutor_id' => $tutor_id,
                    'reply_from' => $tutor_name . ' - ' . $tutor_mobile,
                    'status' => 22, // 22 = WhatsApp Interested
                    'report' => $reply_notes,
                    'assignment_dt' => time()
                );

                if ($existing_assign) {
                    $this->Lead_assignment->update_assignment($existing_assign->assignment_id, $assignment_data);
                    $assignment_id = $existing_assign->assignment_id;
                } else {
                    $assignment_id = $this->Lead_assignment->insert_assignment($assignment_data);
                }

                $this->_log("SUCCESS: Marked Tutor [{$tutor_name} - {$tutor_mobile} (ID: {$tutor_id})] as WhatsApp Interested (status 22) for Lead #{$lead_id}");

                // 9. Send Auto-acknowledgment WhatsApp to tutor
                $ack_sent = false;
                if (!empty($tutor_mobile)) {
                    $subject = !empty($lead->subject) ? $lead->subject : 'Tuition';
                    $ack_sent = $this->whatsapp_service->send_interested_acknowledgment($tutor_mobile, $tutor_name, $lead_id, $subject);
                }

                echo json_encode(array(
                    'status' => 'success',
                    'action' => 'marked_interested',
                    'lead_id' => $lead_id,
                    'tutor_id' => $tutor_id,
                    'tutor_name' => $tutor_name,
                    'assignment_id' => $assignment_id,
                    'status_code' => 22,
                    'status_label' => 'WhatsApp Interested',
                    'auto_reply_sent' => $ack_sent ? true : false,
                    'message' => 'Tutor interest recorded successfully in CRM lead profile.'
                ));
                exit;
            } else {
                echo json_encode(array(
                    'status' => 'warning',
                    'message' => 'Interest detected, but Lead #' . $lead_id . ' not found in database.',
                    'from' => $mobile10,
                    'tutor_id' => $tutor_id
                ));
                exit;
            }
        }

        // If not interested or lead_id could not be resolved
        echo json_encode(array(
            'status' => 'received',
            'is_interested' => $is_interested,
            'lead_id' => $lead_id,
            'tutor_id' => $tutor_id,
            'from' => $mobile10,
            'message' => 'Incoming message logged. No lead matching required.'
        ));
        exit;
    }

    /**
     * Test / Simulation Endpoint for Admin / Developers
     * Lets admin simulate an incoming tutor WhatsApp reply without needing actual WhatsApp
     */
    public function simulate_reply() {
        $mobile = $this->input->get_post('mobile');
        $body = $this->input->get_post('body') ?: 'INTERESTED';
        $lead_id = intval($this->input->get_post('lead_id'));

        if (empty($mobile) || empty($lead_id)) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Please provide mobile and lead_id parameters. Example: ?mobile=9811001035&lead_id=150096&body=INTERESTED+%23150096'
            ));
            exit;
        }

        // Call index with simulated parameters
        $_POST['from'] = $mobile;
        $_POST['body'] = $body;
        $_POST['lead_id'] = $lead_id;

        $this->index();
    }

    protected function _log($message) {
        $log_file = APPPATH . 'logs/whatsapp_webhook.log';
        $dir = dirname($log_file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        $line = "[" . date('Y-m-d H:i:s') . "] " . $message . PHP_EOL;
        @file_put_contents($log_file, $line, FILE_APPEND);
    }
}

