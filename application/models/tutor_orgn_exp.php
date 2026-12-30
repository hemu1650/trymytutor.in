<?php 
class Tutor_orgn_exp extends CI_Model {


    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    function add_tutor_orgn_exp($data)
    {
        $this->db->insert('exp_organization', $data);
		return $this->db->insert_id();
    }

    function update_tutor_orgn_exp($data)
    {
        $this->db->update('tutor', $data, array('id' => $_SESSION['tutor_id']));
    }

    function get_orgnexp_fromid($data){
        if(!empty($data['experience_id'])) {
            $cond_array = array(
                'tutor_id' =>$data['tutor_id'] ,
                'experience_id' => $data['experience_id']
                );
        } else {
            $cond_array = array(
                'tutor_id' =>$data['tutor_id'] 
                );
        }
        $this->db->select('*');
        $this->db->from('exp_organization');
        $this->db->where($cond_array);
        $query = $this->db->get();
        return $query->result_array(); 
    }

    function del_orgnexp($data) {
        $id = $data['del_orgnexp_id'];
        $this->db->where('experience_id', $id);
        $this->db->delete('exp_organization'); 
    }
     function profile_orgnexp_detail($id){
        $cond_array = array(
            'tutor_id' =>$id
        );
        $this->db->select('*');
        $this->db->from('organization_experiences');
        $this->db->where($cond_array);
        $this->db->order_by("organization_experience_id","desc");
        $query = $this->db->get();
        return $query->result_array(); 
    }
}
?>