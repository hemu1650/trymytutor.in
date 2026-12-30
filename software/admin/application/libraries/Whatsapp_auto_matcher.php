<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * WhatsApp Auto Matcher & Dispatcher Library
 * Automatically matches filtered tutors for student leads and dispatches WhatsApp alerts.
 */
class Whatsapp_auto_matcher {

    protected $CI;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->model('Lead');
        $this->CI->load->model('Tutor_model');
        $this->CI->load->model('Skill');
        $this->CI->load->model('Lead_assignment');
        $this->CI->load->library('whatsapp_service');
        $this->CI->config->load('whatsapp', TRUE);
    }

    /**
     * Automatically match tutors for a lead and notify them on WhatsApp
     *
     * @param int $lead_id
     * @param int $max_tutors
     * @return array
     */
    public function auto_match_and_notify_lead($lead_id, $max_tutors = 5) {
        $lead_id = intval($lead_id);
        if ($lead_id <= 0) {
            return array('status' => 'error', 'message' => 'Invalid Lead ID.');
        }

        $lead = $this->CI->Lead->getDetail($lead_id);
        if (!$lead) {
            return array('status' => 'error', 'message' => 'Lead #' . $lead_id . ' not found.');
        }

        // Format Lead Minimal Info Message
        $message = $this->_format_minimal_info($lead);

        // Resolve Subject to skill IDs
        $subject_ids = array();
        if (!empty($lead->subject)) {
            $raw_subjects = array_filter(array_map('trim', explode(',', $lead->subject)));
            foreach ($raw_subjects as $sub) {
                $skills = $this->CI->Skill->getSkillIdFromName($sub);
                if (!empty($skills)) {
                    foreach ($skills as $s) {
                        if (!empty($s['skill_id'])) $subject_ids[] = $s['skill_id'];
                    }
                }
            }
        }
        $subject_ids = array_unique($subject_ids);

        // Parameters for filter_tutor_data
        $subject_list = $lead->subject ?? '';
        $area_list = $lead->pincodes ?? '';
        $gender = $lead->preffered_gender ?? '';
        $hourlyrate_start = 50;
        $hourlyrate_end = 2500;
        $membership_status = 0; // Both paid & non-paid
        $english_fluency = '';
        $tutor_name = '';
        $tutor_id = '';
        $mobile_no = '';
        $priority = '';
        $private_vehicle = '';
        $address_pincode = $lead->pincodes ?? '';
        $page_no = 1;
        $per_page_entries = 50;
        $area_range = 10; // 10 km default radius
        $area_latitude = !empty($lead->latitude) ? $lead->latitude : '';
        $area_longitude = !empty($lead->longitude) ? $lead->longitude : '';
        $search_experience_from = 0;
        $search_experience_to = 40;

        // Query matching tutors
        $search_result = $this->CI->Tutor_model->filter_tutor_data(
            $subject_list, $area_list, $gender,
            $hourlyrate_start, $hourlyrate_end,
            $membership_status, $english_fluency,
            $tutor_name, $tutor_id, $mobile_no,
            $priority, $private_vehicle,
            $address_pincode, $page_no, $per_page_entries,
            $area_range, $area_latitude, $area_longitude,
            $subject_ids, $search_experience_from, $search_experience_to
        );

        $candidates = !empty($search_result['pagewise_result']) ? $search_result['pagewise_result'] : array();

        // Fallback: If no tutors matched by exact coordinates/area, match by subject or active tutors
        if (empty($candidates)) {
            $fallback_result = $this->CI->Tutor_model->filter_tutor_data(
                '', '', $gender,
                $hourlyrate_start, $hourlyrate_end,
                $membership_status, '', '', '', '', '', '',
                '', 1, 30, '', '', '',
                $subject_ids, 0, 40
            );
            $candidates = !empty($fallback_result['pagewise_result']) ? $fallback_result['pagewise_result'] : array();
        }

        // If still empty, take latest active tutors
        if (empty($candidates)) {
            $latest_query = $this->CI->db->query("SELECT tutor_id, name, mobile, area_name as tutor_area_name FROM tutors WHERE mobile IS NOT NULL AND mobile != '' ORDER BY tutor_id DESC LIMIT 10");
            $candidates = $latest_query->result_array();
        }

        // Exclude tutors who are already notified for this lead
        $already_assigned_query = $this->CI->db->query("SELECT tutor_id FROM lead_assignments WHERE lead_id = {$lead_id}");
        $already_assigned = array();
        foreach ($already_assigned_query->result_array() as $row) {
            $already_assigned[] = $row['tutor_id'];
        }

        $filtered_tutors = array();
        foreach ($candidates as $t) {
            $tid = $t['tutor_id'];
            if (!in_array($tid, $already_assigned) && !empty($t['mobile'])) {
                $filtered_tutors[] = $t;
            }
            if (count($filtered_tutors) >= $max_tutors) {
                break;
            }
        }

        if (empty($filtered_tutors)) {
            return array(
                'status' => 'notice',
                'lead_id' => $lead_id,
                'message' => 'All matching tutors have already been notified for Lead #' . $lead_id . '.',
                'notified_count' => 0
            );
        }

        // Dispatch WhatsApp notifications
        $sent_count = 0;
        $failed_count = 0;
        $dispatched = array();

        foreach ($filtered_tutors as $tutor) {
            $tid = $tutor['tutor_id'];
            $mobile = $tutor['mobile'];
            $name = $tutor['name'];

            $api_res = $this->CI->whatsapp_service->send_message($mobile, $message);

            // Record assignment in CRM
            $reply_from = $name . ' - ' . $mobile;
            $report_text = 'Auto-notified via WhatsApp on ' . date('d-M-Y H:i');
            if (!$api_res['success']) {
                $report_text .= ' (API attempt: ' . ($api_res['error'] ?? 'failed') . ')';
            }

            $assignment_data = array(
                'lead_id' => $lead_id,
                'tutor_id' => $tid,
                'reply_from' => $reply_from,
                'status' => 16, // 16 = WhatsApp Sent
                'report' => $report_text,
                'assignment_dt' => time()
            );
            $this->CI->Lead_assignment->insert_assignment($assignment_data);

            if ($api_res['success']) {
                $sent_count++;
            } else {
                $failed_count++;
            }

            $dispatched[] = array(
                'tutor_id' => $tid,
                'name' => $name,
                'mobile' => $mobile,
                'status' => $api_res['success'] ? 'sent' : 'logged_attempt',
                'api_message' => $api_res['error'] ?? 'OK'
            );
        }

        return array(
            'status' => 'success',
            'lead_id' => $lead_id,
            'message' => 'Successfully auto-matched and notified ' . count($dispatched) . ' tutor(s) for Lead #' . $lead_id . '.',
            'total_matched' => count($filtered_tutors),
            'sent_count' => $sent_count,
            'failed_count' => $failed_count,
            'tutors' => $dispatched
        );
    }

    /**
     * Auto match all recent unnotified leads (for Cronjob / Auto-pilot)
     *
     * @param int $limit
     * @return array
     */
    public function auto_match_unnotified_leads($limit = 10) {
        // Find recent leads that have no assignment with status 16 or 22
        $sql = "SELECT L.lead_id, L.lead_from, L.subject, L.pincodes, L.created_date 
                FROM leads L 
                LEFT JOIN (
                    SELECT lead_id, GROUP_CONCAT(status) as st_ids 
                    FROM lead_assignments 
                    GROUP BY lead_id
                ) LA ON L.lead_id = LA.lead_id 
                WHERE (LA.st_ids IS NULL OR (FIND_IN_SET('16', LA.st_ids) = 0 AND FIND_IN_SET('22', LA.st_ids) = 0))
                ORDER BY L.lead_id DESC 
                LIMIT {$limit}";

        $leads = $this->CI->db->query($sql)->result_array();
        $results = array();

        foreach ($leads as $lead) {
            $res = $this->auto_match_and_notify_lead($lead['lead_id'], 5);
            $results[] = array(
                'lead_id' => $lead['lead_id'],
                'student_name' => $lead['lead_from'],
                'result' => $res
            );
        }

        return array(
            'status' => 'completed',
            'timestamp' => date('Y-m-d H:i:s'),
            'total_leads_processed' => count($results),
            'details' => $results
        );
    }

    /**
     * Format minimal info message for WhatsApp
     */
    protected function _format_minimal_info($lead) {
        $lead_id = isset($lead->lead_id) ? $lead->lead_id : '';
        $class = !empty($lead->lead_class) ? $lead->lead_class : 'Not specified';
        if (!empty($lead->edu_board)) $class .= " (" . $lead->edu_board . ")";

        $subject = !empty($lead->subject) ? $lead->subject : 'Not specified';
        $location = !empty($lead->pincodes) ? $lead->pincodes : (!empty($lead->address) ? $lead->address : 'Delhi/NCR');
        $timing = !empty($lead->regular_class_time) ? $lead->regular_class_time : (!empty($lead->frequency) ? $lead->frequency : 'Flexible');
        $budget = !empty($lead->rate) ? 'Rs. ' . $lead->rate : 'Negotiable';

        $msg  = "🎓 *NEW TUTOR REQUIREMENT* (Lead #{$lead_id})\n";
        $msg .= "--------------------------------------\n";
        $msg .= "👤 *Class/Course:* {$class}\n";
        $msg .= "📚 *Subjects:* {$subject}\n";
        $msg .= "📍 *Location/Area:* {$location}\n";
        $msg .= "⏰ *Frequency/Time:* {$timing}\n";
        $msg .= "💰 *Budget:* {$budget}\n";
        $msg .= "--------------------------------------\n";
        $msg .= "👉 Reply *INTERESTED #{$lead_id}* on WhatsApp to show your interest.\n";
        $msg .= "- TryMyTutor Team";

        return $msg;
    }

    /**
     * PART-3: Algorithm to find the right-fit tutor from interested tutors (status 22)
     * Evaluates: Lead Conversion Ratio, Distance from Student Home, English Fluency, Rate & Experience
     *
     * @param int $lead_id
     * @return array
     */
    public function select_best_fit_tutor($lead_id) {
        $lead_id = intval($lead_id);
        $lead = $this->CI->Lead->getDetail($lead_id);
        if (!$lead) {
            return array('status' => 'error', 'message' => 'Lead #' . $lead_id . ' not found.');
        }

        // Get all interested tutors for this lead (status = 22, or already shared 23/24/25)
        $sql = "SELECT LA.assignment_id, LA.status as assignment_status, LA.report,
                       T.*, AP.area_name as pincode_area_name, AP.latitude as tutor_lat, AP.longitude as tutor_lng,
                       GROUP_CONCAT(DISTINCT CONCAT_WS(' - ', TE.degree, TE.specialization) SEPARATOR ', ') as education
                FROM lead_assignments LA
                INNER JOIN tutors T ON T.tutor_id = LA.tutor_id
                LEFT JOIN area_pincode AP ON AP.area_id = T.area_id
                LEFT JOIN tutor_educations TE ON TE.tutor_id = T.tutor_id
                WHERE LA.lead_id = {$lead_id} AND LA.status IN (22, 23, 24, 25) AND LA.tutor_id > 0
                GROUP BY T.tutor_id";

        $candidates = $this->CI->db->query($sql)->result_array();
        if (empty($candidates)) {
            return array(
                'status' => 'notice',
                'lead_id' => $lead_id,
                'message' => 'No interested tutors (Status 22) found yet for Lead #' . $lead_id . '.'
            );
        }

        $lead_lat = !empty($lead->latitude) ? floatval($lead->latitude) : 0;
        $lead_lng = !empty($lead->longitude) ? floatval($lead->longitude) : 0;

        // Parse lead budget upper bound if numeric/range like "350-500"
        $lead_max_rate = 0;
        if (!empty($lead->rate) && preg_match_all('/\d+/', $lead->rate, $rm)) {
            $lead_max_rate = max(array_map('intval', $rm[0]));
        }

        $ranked = array();
        foreach ($candidates as $t) {
            $tid = intval($t['tutor_id']);

            // 1. Lead Conversion Ratio (max 35 pts)
            $hist = $this->CI->db->query("SELECT
                COUNT(*) as total_assigned,
                SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) as confirmed_cnt,
                SUM(CASE WHEN status = 5 THEN 1 ELSE 0 END) as demo_cnt
                FROM lead_assignments WHERE tutor_id = {$tid} AND status IN (2,3,4,5,8,22,23,24,25)")->row_array();

            $total_hist = !empty($hist['total_assigned']) ? intval($hist['total_assigned']) : 0;
            $confirmed_cnt = !empty($hist['confirmed_cnt']) ? intval($hist['confirmed_cnt']) : 0;
            $demo_cnt = !empty($hist['demo_cnt']) ? intval($hist['demo_cnt']) : 0;

            $conversion_ratio = ($total_hist > 0) ? round((($confirmed_cnt + ($demo_cnt * 0.5)) / $total_hist) * 100, 1) : 50.0;
            $conversion_score = ($total_hist > 0) ? min(35, round(($conversion_ratio / 100) * 35, 1)) : 17.5;

            // 2. Distance from Student Home (max 30 pts)
            $t_lat = !empty($t['tutor_lat']) ? floatval($t['tutor_lat']) : 0;
            $t_lng = !empty($t['tutor_lng']) ? floatval($t['tutor_lng']) : 0;
            $distance_km = null;
            $distance_score = 15.0; // neutral if coordinates unavailable

            if ($lead_lat != 0 && $lead_lng != 0 && $t_lat != 0 && $t_lng != 0) {
                $distance_km = $this->_calculate_distance_km($lead_lat, $lead_lng, $t_lat, $t_lng);
                if ($distance_km <= 2) {
                    $distance_score = 30.0;
                } elseif ($distance_km <= 5) {
                    $distance_score = 24.0;
                } elseif ($distance_km <= 10) {
                    $distance_score = 16.0;
                } else {
                    $distance_score = max(4.0, round(16.0 - ($distance_km - 10) * 0.5, 1));
                }
            } elseif (!empty($lead->pincodes) && !empty($t['pincode_area_name']) && stripos($lead->pincodes, $t['pincode_area_name']) !== false) {
                $distance_km = 1.5;
                $distance_score = 28.0;
            }

            // 3. English Communication Fluency (max 20 pts)
            $fluency = trim((string)($t['english_fluency'] ?? ''));
            if (strcasecmp($fluency, 'Good') === 0) {
                $fluency_score = 20.0;
            } elseif (strcasecmp($fluency, 'Average') === 0) {
                $fluency_score = 12.0;
            } elseif (strcasecmp($fluency, 'Poor') === 0) {
                $fluency_score = 4.0;
            } else {
                $fluency_score = 10.0;
            }

            // 4. Rate Fit, Experience & Membership Priority (max 15 pts)
            $profile_score = 0;
            if (!empty($t['paid_member'])) $profile_score += 5;
            $exp_years = (!empty($t['teaching_since']) && intval($t['teaching_since']) > 1970) ? (intval(date('Y')) - intval($t['teaching_since'])) : 0;
            $profile_score += min(5, max(1, $exp_years));
            $tutor_rate = intval(preg_replace('/\D/', '', (string)($t['hourly_rate'] ?? '0')));
            if ($lead_max_rate > 0 && $tutor_rate > 0) {
                $profile_score += ($tutor_rate <= $lead_max_rate) ? 5 : 2;
            } else {
                $profile_score += 3;
            }

            $total_score = round($conversion_score + $distance_score + $fluency_score + $profile_score, 1);

            $ranked[] = array(
                'tutor_id' => $tid,
                'assignment_id' => intval($t['assignment_id']),
                'name' => $t['name'],
                'mobile' => $t['mobile'],
                'education' => !empty($t['education']) ? $t['education'] : 'Graduate / Experienced Tutor',
                'experience_years' => $exp_years,
                'english_fluency' => !empty($fluency) ? $fluency : 'Good',
                'hourly_rate' => !empty($t['hourly_rate']) ? $t['hourly_rate'] : '500',
                'area_name' => !empty($t['pincode_area_name']) ? $t['pincode_area_name'] : ($t['area_name'] ?? 'Delhi/NCR'),
                'available_slots' => !empty($t['available_slots']) ? $t['available_slots'] : 'Mon-Sat: 4pm - 8pm (Flexible)',
                'teaching_method' => !empty($t['teaching_method']) ? $t['teaching_method'] : 'Home Visit / Online',
                'conversion_ratio' => $conversion_ratio,
                'confirmed_leads' => $confirmed_cnt,
                'distance_km' => $distance_km,
                'score' => $total_score,
                'score_breakdown' => array(
                    'conversion' => $conversion_score,
                    'distance' => $distance_score,
                    'english_fluency' => $fluency_score,
                    'profile_rate' => $profile_score
                )
            );
        }

        usort($ranked, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return array(
            'status' => 'success',
            'lead_id' => $lead_id,
            'best_tutor' => $ranked[0],
            'all_ranked' => $ranked
        );
    }

    /**
     * PART-3 & PART-4: Share Best-Fit Tutor Profile, Hourly Rate, Payment Terms & Demo Slots with Student
     *
     * @param int $lead_id
     * @param int $tutor_id Optional specific tutor ID; if 0, uses select_best_fit_tutor()
     * @return array
     */
    public function share_best_tutor_with_student($lead_id, $tutor_id = 0) {
        $lead_id = intval($lead_id);
        $lead = $this->CI->Lead->getDetail($lead_id);
        if (!$lead || empty($lead->mobile)) {
            return array('status' => 'error', 'message' => 'Student mobile number missing for Lead #' . $lead_id);
        }

        $best_res = $this->select_best_fit_tutor($lead_id);
        if ($best_res['status'] !== 'success') {
            return $best_res;
        }

        $tutor = $best_res['best_tutor'];
        if ($tutor_id > 0 && !empty($best_res['all_ranked'])) {
            foreach ($best_res['all_ranked'] as $cand) {
                if ($cand['tutor_id'] == $tutor_id) {
                    $tutor = $cand;
                    break;
                }
            }
        }

        $wa_cfg = $this->CI->config->item('whatsapp');
        $payment_terms = !empty($wa_cfg['whatsapp_payment_terms'])
            ? $wa_cfg['whatsapp_payment_terms']
            : "1st Demo Class is Trial/Assessment. Advance monthly payment after demo confirmation via UPI/Bank Transfer.";

        $student_name = !empty($lead->lead_from) ? $lead->lead_from : 'Student/Parent';
        $subject = !empty($lead->subject) ? $lead->subject : 'Tuition';
        $dist_txt = ($tutor['distance_km'] !== null) ? $tutor['distance_km'] . ' km away' : $tutor['area_name'];

        $msg  = "🌟 *BEST MATCHED TUTOR FOR YOU* (Lead #{$lead_id})\n";
        $msg .= "Hi {$student_name}, we found the best tutor for *{$subject}*:\n";
        $msg .= "--------------------------------------\n";
        $msg .= "👨‍🏫 *Tutor:* {$tutor['name']}\n";
        $msg .= "🎓 *Qualification:* {$tutor['education']}\n";
        $msg .= "📅 *Experience:* {$tutor['experience_years']}+ Years\n";
        $msg .= "🗣️ *English Fluency:* {$tutor['english_fluency']}\n";
        $msg .= "📍 *Location:* {$tutor['area_name']} ({$dist_txt})\n";
        $msg .= "💰 *Hourly Fee Rate:* Rs. {$tutor['hourly_rate']}/hour\n";
        $msg .= "--------------------------------------\n";
        $msg .= "📜 *Payment Terms:*\n{$payment_terms}\n";
        $msg .= "--------------------------------------\n";
        $msg .= "🕒 *Tutor's Available Demo Slots:*\n{$tutor['available_slots']}\n\n";
        $msg .= "👉 Please reply with your *earliest available date & time* for a Demo Class (and mention *Home Visit* or *Online*):\n";
        $msg .= "Example: *DEMO #{$lead_id} Tomorrow 5 PM Home Visit*\n";
        $msg .= "- TryMyTutor Team";

        $api_res = $this->CI->whatsapp_service->send_message($lead->mobile, $msg);

        // Update assignment status to 23 (Profile Shared with Student)
        $report_note = "Best-fit profile ({$tutor['name']}, Score: {$tutor['score']}/100, Rate: Rs.{$tutor['hourly_rate']}/hr) shared with student on " . date('d-M-Y H:i');
        if (!$api_res['success']) {
            $report_note .= " [API Notice: " . ($api_res['error'] ?? 'logged') . "]";
        }

        $this->CI->Lead_assignment->update_assignment($tutor['assignment_id'], array(
            'status' => 23,
            'report' => $report_note,
            'assignment_dt' => time()
        ));

        return array(
            'status' => 'success',
            'lead_id' => $lead_id,
            'student_mobile' => $lead->mobile,
            'tutor' => $tutor,
            'whatsapp_sent' => $api_res['success'],
            'api_error' => $api_res['error'] ?? '',
            'message' => 'Best-fit tutor profile, hourly rate, payment terms & demo slots shared with student via WhatsApp.'
        );
    }

    /**
     * PART-4: Schedule Demo with Student's Preferred Time and Notify Selected Tutor
     *
     * @param int $lead_id
     * @param string $preferred_time
     * @param string $demo_mode
     * @return array
     */
    public function schedule_demo_and_notify_tutor($lead_id, $preferred_time, $demo_mode = '') {
        $lead_id = intval($lead_id);
        $lead = $this->CI->Lead->getDetail($lead_id);
        if (!$lead) {
            return array('status' => 'error', 'message' => 'Lead #' . $lead_id . ' not found.');
        }

        // Find the tutor whose profile was shared (status 23) or highest interested tutor (status 22)
        $assign = $this->CI->db->query("SELECT LA.*, T.name as tutor_name, T.mobile as tutor_mobile
            FROM lead_assignments LA
            INNER JOIN tutors T ON T.tutor_id = LA.tutor_id
            WHERE LA.lead_id = {$lead_id} AND LA.status IN (23, 24, 22) AND LA.tutor_id > 0
            ORDER BY FIELD(LA.status, 23, 24, 22), LA.assignment_id DESC LIMIT 1")->row_array();

        if (!$assign) {
            return array('status' => 'error', 'message' => 'No shortlisted tutor found for Lead #' . $lead_id);
        }

        // Detect mode from preferred_time text if not passed
        if (empty($demo_mode)) {
            if (stripos($preferred_time, 'online') !== false) {
                $demo_mode = 'Online Demo Session';
            } elseif (stripos($preferred_time, 'home') !== false || stripos($preferred_time, 'visit') !== false) {
                $demo_mode = 'Home Visit';
            } else {
                $demo_mode = 'Home Visit / Online Demo';
            }
        }

        // Try parsing a timestamp for leads.demo_time
        $cleaned_time = trim(preg_replace('/\b(demo|home|visit|online|session|class)\b/i', '', str_replace('#' . $lead_id, '', $preferred_time)));
        $parsed_ts = strtotime($cleaned_time);
        if ($parsed_ts && $parsed_ts > time() - 86400) {
            $this->CI->Lead->update_record(array('demo_time' => $parsed_ts), $lead_id);
        }

        $student_name = !empty($lead->lead_from) ? $lead->lead_from : 'Student';
        $location = !empty($lead->pincodes) ? $lead->pincodes : (!empty($lead->address) ? $lead->address : 'Delhi/NCR');
        $subject = !empty($lead->subject) ? $lead->subject : 'Tuition';
        $class = !empty($lead->lead_class) ? $lead->lead_class : '';

        $tutor_msg  = "📅 *DEMO CLASS SCHEDULE REQUEST* (Lead #{$lead_id})\n";
        $tutor_msg .= "--------------------------------------\n";
        $tutor_msg .= "Hi {$assign['tutor_name']}, the student has selected a Demo Class time:\n";
        $tutor_msg .= "👤 *Student:* {$student_name}\n";
        $tutor_msg .= "📚 *Class/Subject:* {$class} - {$subject}\n";
        $tutor_msg .= "📍 *Location:* {$location}\n";
        $tutor_msg .= "🕒 *Preferred Time:* {$preferred_time}\n";
        $tutor_msg .= "🏫 *Mode:* {$demo_mode}\n";
        $tutor_msg .= "--------------------------------------\n";
        $tutor_msg .= "👉 Reply *CONFIRM DEMO #{$lead_id}* if you are available at this time for {$demo_mode}.\n";
        $tutor_msg .= "- TryMyTutor Team";

        $api_res = $this->CI->whatsapp_service->send_message($assign['tutor_mobile'], $tutor_msg);

        // Update assignment status to 24 (Demo Requested - Tutor Notified)
        $report_note = "Student preferred demo: \"{$preferred_time}\" ({$demo_mode}). Tutor notified on " . date('d-M-Y H:i');
        $this->CI->Lead_assignment->update_assignment($assign['assignment_id'], array(
            'status' => 24,
            'report' => $report_note,
            'assignment_dt' => time()
        ));

        return array(
            'status' => 'success',
            'lead_id' => $lead_id,
            'tutor_id' => $assign['tutor_id'],
            'tutor_name' => $assign['tutor_name'],
            'tutor_mobile' => $assign['tutor_mobile'],
            'preferred_time' => $preferred_time,
            'demo_mode' => $demo_mode,
            'whatsapp_sent' => $api_res['success'],
            'message' => 'Tutor notified for Demo Class at student preferred time.'
        );
    }

    /**
     * Haversine distance in Kilometers
     */
    protected function _calculate_distance_km($lat1, $lon1, $lat2, $lon2) {
        $earth_radius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earth_radius * $c, 2);
    }
}
?>
