<?php
class Tutor_payment_collection extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

	public function insert_record($data){
		$this->db->insert('tutor_payment_collections', $data);
        return $this->db->insert_id();
	}
	public function update_record($payment_id=0, $data = array()){
		if($payment_id){
			$this->db->update('tutor_payment_collections', $data, array('payment_id' => $payment_id));   
			return 1;
		}
		else 
			return 0; 
	}
	public function delete_record($data){
		$this->db->delete("tutor_payment_collections",$data);
	}

	public function getTutorWisePayment($tutor_id){
		$cond_array = array('tutor_id'=>$tutor_id);
        $query =$this->db->get_where('tutor_payment_collections',$cond_array);
        return $query->result_array();
	}

	public function getPaymentCollectionReport(){
		$sql = "";
		$sql = "select PaymentCollection.*,Tutor.name from tutor_payment_collections as PaymentCollection";
		$sql .= " left join tutors as Tutor on Tutor.tutor_id = PaymentCollection.tutor_id";
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}

} 
?>