<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * WhatsApp Auto Controller
 * Handles automated matching & WhatsApp notification triggers via cron or 1-click UI.
 */
class Whatsapp_auto extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('whatsapp_auto_matcher');
    }

    /**
     * Auto match and notify tutors for a specific lead
     * URL: /software/admin/whatsapp_auto/lead/<lead_id>
     */
    public function lead($lead_id = 0) {
        $lead_id = intval($lead_id);
        if ($lead_id <= 0) {
            $lead_id = intval($this->input->get_post('lead_id'));
        }

        if ($lead_id <= 0) {
            echo json_encode(array('status' => 'error', 'message' => 'Valid Lead ID is required.'));
            return;
        }

        $limit = intval($this->input->get_post('limit'));
        if ($limit <= 0) $limit = 5;

        $result = $this->whatsapp_auto_matcher->auto_match_and_notify_lead($lead_id, $limit);
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * Auto-pilot Cronjob endpoint: Processes all recent unnotified leads
     * URL: /software/admin/whatsapp_auto/run
     * CLI: php index.php whatsapp_auto run
     */
    public function run() {
        $limit = intval($this->input->get_post('limit'));
        if ($limit <= 0) $limit = 10;

        $result = $this->whatsapp_auto_matcher->auto_match_unnotified_leads($limit);
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * Quick status check
     */
    public function status() {
        $total_leads = $this->db->count_all('leads');
        $total_notified = $this->db->query("SELECT COUNT(DISTINCT lead_id) as cnt FROM lead_assignments WHERE status = 16")->row()->cnt ?? 0;
        $total_interested = $this->db->query("SELECT COUNT(DISTINCT lead_id) as cnt FROM lead_assignments WHERE status = 22")->row()->cnt ?? 0;

        $data = array(
            'automation' => 'active',
            'timestamp' => date('Y-m-d H:i:s'),
            'total_leads' => $total_leads,
            'leads_notified_on_whatsapp' => $total_notified,
            'leads_with_interested_tutors' => $total_interested
        );

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    /**
     * PART-3: Find Best-Fit Tutor from interested tutors (JSON ranking)
     * URL: /software/admin/whatsapp_auto/best_fit/<lead_id>
     */
    public function best_fit($lead_id = 0) {
        $lead_id = intval($lead_id) ?: intval($this->input->get_post('lead_id'));
        $result = $this->whatsapp_auto_matcher->select_best_fit_tutor($lead_id);
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * PART-3 & PART-4: Share Best-Fit Tutor Profile, Hourly Rate, Payment Terms & Demo Slots with Student via WhatsApp
     * URL: /software/admin/whatsapp_auto/share_best/<lead_id>
     */
    public function share_best($lead_id = 0, $tutor_id = 0) {
        $lead_id = intval($lead_id) ?: intval($this->input->get_post('lead_id'));
        $tutor_id = intval($tutor_id) ?: intval($this->input->get_post('tutor_id'));
        $result = $this->whatsapp_auto_matcher->share_best_tutor_with_student($lead_id, $tutor_id);
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * PART-4: Schedule Demo with Student's Preferred Time and Notify Tutor
     * URL: /software/admin/whatsapp_auto/schedule_demo/<lead_id>
     */
    public function schedule_demo($lead_id = 0) {
        $lead_id = intval($lead_id) ?: intval($this->input->get_post('lead_id'));
        $preferred_time = $this->input->get_post('preferred_time');
        $demo_mode = $this->input->get_post('demo_mode');

        if (empty($preferred_time)) {
            header('Content-Type: application/json');
            echo json_encode(array('status' => 'error', 'message' => 'preferred_time is required.'));
            return;
        }

        $result = $this->whatsapp_auto_matcher->schedule_demo_and_notify_tutor($lead_id, $preferred_time, $demo_mode);
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}
?>
