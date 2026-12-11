<?php
class About extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
	}
	function index(){
		$x['tot_assatidz']=$this->db->get('tbl_assatidz')->num_rows();
		$x['tot_anak_asuh']=$this->db->get('anak_asuh')->num_rows();
		$x['tot_files']=$this->db->get('tbl_files')->num_rows();
		$x['tot_program']=$this->db->get('tbl_program')->num_rows();
		$this->load->view('depan/v_about',$x);
	}
}
