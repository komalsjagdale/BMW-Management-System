<?php

class incharge_qual_model extends CI_Model {

	function get_records()
	{
		$query = $this->db->get('occupier_incharge_qual_data_entity');
		return $query->result();
	}

	function get_records_by_id($id)
	{
		$this->db->where('occupier_incharge_id',$id);
		$query = $this->db->get('occupier_incharge_qual_data_entity');
		return $query->result();
	}

	function add_occupier_incharge_certificates($incharge_id)
	{		
		if ($_POST['qual'])
		{
			$this->db->query("delete from occupier_incharge_qual_data_entity where occupier_id = '$incharge_id'");

			for($i=0;$i<count($_POST['qual']);$i++)
			{
				$qual = $_POST['qual'][$i];
				$data2 = array(
					'occupier_id' => $incharge_id,
					'qualification_id' => $qual
				);
				$this->db->insert('occupier_incharge_qual_data_entity', $data2);
			}
			$insert_id=$this->db->insert_id();
			return $insert_id;

		}
	}

}
