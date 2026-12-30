<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Search extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if (empty($_COOKIE['tmt_login_user'])) {
            redirect("login");
        }
        $this->load->model('search_mob');
        $this->load->model('User');
    }

    function index()
    {
        User::checkLogin();
        $this->load->main_template('search');
    }

    public function Search_Mob()
    {
        $data = array();
        $mob = trim((string)$this->input->get_post('mob'));
        if (!empty($mob)) {
            $data['lead'] = $this->search_mob->Search_leads($mob);
            $data['tutor'] = $this->search_mob->Search_tutors($mob);
        } else {
            $data['lead'] = $this->search_mob->Search_leads();
            $data['tutor'] = $this->search_mob->Search_tutors();
        }
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
