<?php 
class Tutor_achievements extends CI_Model {


    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    function add_tutor_achievements($data)
    {
        $this->db->insert('tutor_achievements', $data);
		return $this->db->insert_id();
    }
    function get_achivement_detail($data){
        if(!empty($data['achivement_id'])) {
            $cond_array = array(
                'tutor_id' =>$data['tutor_id'] ,
                'achievement_id' => $data['achievement_id']
                );
        } else {
            $cond_array = array(
                'tutor_id' =>$data['tutor_id'] 
                );
        }
        $this->db->select('*');
        $this->db->from('tutor_achievements');
        $this->db->where($cond_array);
        $query = $this->db->get();
        return $query->result_array(); 
    }

    function delete_achievement_detail($data) {
        $id = $data['achievement_id'];
        $this->db->where('achievement_id', $id);
        $this->db->delete('tutor_achievements'); 
    }
}
?>