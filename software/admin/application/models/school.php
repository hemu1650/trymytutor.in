<?php 
class School extends CI_Model {


    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    function getschools()
    {
        $query =  $this->db->get("schools");   
        return    $result = $query->result_array();
    }

    public function insert_record($data){
        $this->db->insert('schools', $data);
        return $this->db->insert_id();
    }
    public function update_record($school_id=0, $data = array()){
        if($school_id){
            $this->db->update('schools', $data, array('school_id' => $school_id));   
            return $school_id;
        }
        else 
            return 0;
    }

    public function delete_record($data){
        $this->db->delete("schools",$data);
    }

    function get_filtered_school($search_term){
        $query =  $this->db->query("select school_name,branch,city from schools where school_name LIKE '%".$search_term."%' order by school_name ASC limit 0,20");   
        $results = $query->result_array();
        $schools = array();
        foreach($results as $result){
            $temp = '';
            if(!empty($result['branch']))
                $temp = ','.$result['branch'];

            if(!empty($result['city']))
                $temp .= ','.$result['city'];
            
            $schools[] = $result['school_name'].$temp;
        }
        return $schools;
    }
}