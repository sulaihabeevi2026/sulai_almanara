<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Report_model');
        $this->load->library('session');
        $this->load->library('upload'); 

        if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
        }
    }

    // Show Add Staff form
    public function add() {
         // ✅ Set cache prevention headers here — this is correct!
        $this->output
             ->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT')
             ->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT')
             ->set_header('Cache-Control: no-store, no-cache, must-revalidate')
             ->set_header('Cache-Control: post-check=0, pre-check=0', false)
             ->set_header('Pragma: no-cache');

        $this->load->view('addreport');
    }

    public function save()
    {
        // Check form submit
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $original_name = $_FILES['imgfile']['name'];
        $upload_path   = './uploads/';

        if (file_exists($upload_path . $original_name)) {
        $this->session->set_flashdata('error', 'File already exists !');
        redirect('Report/add');
        exit;
           }

            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
            $config['max_size']      = 2048;
            $config['file_name']     = $original_name; 
            $config['encrypt_name']  = FALSE;
           
           
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('imgfile')) {

                // Upload error
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('Report/add');

            } else {

                // Upload success
                $uploadData = $this->upload->data();

                // Prepare data
                $data = [
                    'ownerid'     => $this->input->post('ownerid'),
                    'currentdate'     => $this->input->post('currentdate'),
                    'ownername'   => $this->input->post('name'),
                    'phone'        => $this->input->post('phone'),
                    'animalcode'  => $this->input->post('animalcode'),
                    'date'    => $this->input->post('date'),
                    'animalname'  => $this->input->post('animalname'),
                    'imagefile'        => $uploadData['file_name']

                ];

           
                if ($this->Report_model->insert_detail($data)) {
                    $this->session->set_flashdata('success', 'Details added successfully');
                } else {
                    $this->session->set_flashdata('error', 'Database insert failed');
                }

                redirect('Report/add');
               }
           }
              $this->load->view('addreport');
          }

public function index()
  {
    $this->load->library('pagination');

    // Get search query from GET parameter
    $search = $this->input->get('search', true) ?? '';
    $search = trim((string) $search);
    $search = preg_replace('/[^\P{C}]+/u', '', $search); // remove invisible/control chars

    // Get total rows from model
    $total_rows = $this->Report_model->get_total_count($search);

    // Force pagination links to show even if only 1 record
    if ($total_rows <= 3) { // 3 = per_page
        $total_rows = 4;     // Force at least one pagination link
    }

    // Pagination settings
    $config['base_url'] = site_url('Report/index?search=' . urlencode($search));
    $config['total_rows'] = $total_rows;
    $config['per_page'] = 3;
    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'page';

    // Bootstrap 5 pagination
    $config['full_tag_open'] = '<ul class="pagination">';
    $config['full_tag_close'] = '</ul>';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['first_link'] = '<i class="tf-icon bx bx-chevrons-left"></i>';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['last_link'] = '<i class="tf-icon bx bx-chevrons-right"></i>';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['next_link'] = '<i class="tf-icon bx bx-chevron-right"></i>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['prev_link'] = '<i class="tf-icon bx bx-chevron-left"></i>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];

    $this->pagination->initialize($config);

    // Current page
    $page = (int) $this->input->get('page');
    $page = ($page) ? $page : 0;

    // Get records for current page
    $data['report'] = $this->Report_model->get_filtered_records($search, $config['per_page'], $page);
    $data['pagination_links'] = $this->pagination->create_links();
    $data['search'] = $search;

    $this->load->view('managereport', $data);
}


//edit
     public function edit($id) {
    $data['report'] = $this->Report_model->get_report_by_id($id);

    if (!$data['report']) {
        $this->session->set_flashdata('error', 'StoreOwner not found!');
        redirect('Report/index');
    }

    $this->load->view('editreport', $data); // Create this view
}

public function update($id)
{
    if ($this->input->post()) {

        // Get old record
        $old = $this->Report_model->get_report_by_id($id);
        $image = $old->imagefile; // default old image

        // Check if new image uploaded
        if (!empty($_FILES['imgfile']['name'])) {

            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('imgfile')) {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('Report/edit/'.$id);
            }
        }

        $data = [
            'ownerid'    => $this->input->post('ownerid'),
            'currentdate'     => $this->input->post('currentdate'),
            'ownername'  => $this->input->post('ownername'), 
            'phone'      => $this->input->post('phone'),
            'animalcode' => $this->input->post('animalcode'),
            'date'       => $this->input->post('date'),
            'animalname' => $this->input->post('animalname'),
            'imagefile'  => $image
        ];

        if ($this->Report_model->update_report($id, $data)) {
            $this->session->set_flashdata('success', 'Report updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update Report!');
        }

        redirect('Report/index');
    }
}


//delete
public function delete($id) {
    $deleted = $this->Report_model->delete_report($id);

    if($deleted) {
        $this->session->set_flashdata('success', 'Report deleted successfully!');
    } else {
        $this->session->set_flashdata('error', 'Failed to delete Report!');
    }

    redirect('Report/index');
}


// View a single StoreOwner
public function view($id) {
    $data['report'] = $this->Report_model->get_report_by_id($id);

    if (!$data['report']) {
        $this->session->set_flashdata('error', 'Report not found!');
        redirect('Report/index');
    }

    $this->load->view('viewreport', $data);
}
 ///serach and select opton for fileter page
 
 public function search_phone() {
  $phone = $this->input->post('phone');
  $data = $this->Report_model->search_phone($phone);
  echo json_encode($data);
}
// automatic table for filter page
public function get_records() {
    $phone = $this->input->post('phone');
    $records = $this->Report_model->get_records_by_phone($phone);
    echo json_encode($records);
}


}
