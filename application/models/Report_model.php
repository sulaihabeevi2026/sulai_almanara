<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    public function insert_detail($data)
    {
        return $this->db->insert('report_page', $data);
    }



     // Fetch all storeowners with optional search
   public function get_all_report($search = null) {
    if ($search) {
        $this->db->like('ownerid', $search);
        $this->db->like('currentdate', $search);
        $this->db->or_like('ownername', $search);
        $this->db->or_like('phone', $search);
        $this->db->or_like('animalcode', $search);
        $this->db->or_like('date', $search);
        $this->db->or_like('animalname', $search);
        $this->db->or_like('imagefile', $search);
      }
    $this->db->order_by('id', 'DESC');
    return $this->db->get('report_page')->result(); // returns array of objects
}

//edit
public function get_report_by_id($id) {
    return $this->db->get_where('report_page', ['id' => $id])->row(); // single object
}
//update
public function update_report($id, $data) {
    $this->db->where('id', $id);
    return $this->db->update('report_page', $data); // TRUE/FALSE
}
//delete
public function delete_report($id) {
    return $this->db->delete('report_page', ['id' => $id]);
}



//pagination
public function get_total_count($search = '')
{
    if ($search) {
         $this->db->like('ownerid', $search);
         $this->db->like('currentdate', $search);
        $this->db->or_like('ownername', $search);
        $this->db->or_like('phone', $search);
        $this->db->or_like('animalcode', $search);
        $this->db->or_like('date', $search);
        $this->db->or_like('animalname', $search);
        $this->db->or_like('imagefile', $search);
    }
    return $this->db->count_all_results('report_page');
}

public function get_filtered_records($search = '', $limit = 6, $offset = 0)
{
    if ($search) {
        $this->db->like('ownerid', $search);
         $this->db->like('currentdate', $search);
        $this->db->or_like('ownername', $search);
        $this->db->or_like('phone', $search);
        $this->db->or_like('animalcode', $search);
        $this->db->or_like('date', $search);
        $this->db->or_like('animalname', $search);
        $this->db->or_like('imagefile', $search);
    }
    $this->db->limit($limit, $offset);
    return $this->db->get('report_page')->result();
} 
//search and select for filter page

public function search_phone($phone) {
  $this->db->select('phone, ownername');
  $this->db->like('phone', $phone);
  $this->db->limit(10);
  return $this->db->get('report_page')->result();
}
//automatic table for filter page
public function get_records_by_phone($phone) {
    $this->db->select('date, imagefile');
    $this->db->where('phone', $phone);
    return $this->db->get('report_page')->result();
}

}
