<?php 
class School extends CI_Model {


    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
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
            
            $schools[] = ucwords(strtolower($result['school_name'].$temp));
        }
        return $schools;
    }
}