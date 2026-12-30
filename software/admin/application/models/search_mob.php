<?php
class search_mob extends CI_Model{
    
    public function Search_leads($mob = '')
    {
        if (empty($mob)) {
            return $this->db->order_by('lead_id', 'DESC')->limit(50)->get('leads')->result();
        }
        $query = $this->db
            ->or_like('mobile', $mob)
            ->or_like('alternate_mobile', $mob)
            ->or_like('alternate_mobile2', $mob)
            ->or_like('alternate_mobile3', $mob)
            ->get('leads');
        return $query->result();
    }

    public function Search_tutors($mob = '')
    {
        if (empty($mob)) {
            return $this->db->order_by('tutor_id', 'DESC')->limit(50)->get('tutors')->result();
        }
        $qry = $this->db
            ->or_like('mobile', $mob)
            ->or_like('alternate_mobile', $mob)
            ->or_like('alternate_mobile_2', $mob)
            ->or_like('alternate_mobile_3', $mob)
            ->get('tutors');
        return $qry->result();
    }
}
