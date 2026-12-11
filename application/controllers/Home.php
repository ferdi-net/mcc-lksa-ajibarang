<?php
class Home extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('m_tulisan');
		$this->load->model('m_galeri');
		$this->load->model('m_pengumuman');
		$this->load->model('m_program');
		$this->load->model('m_files');
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
	}
	function index(){
			$x['berita']=$this->m_tulisan->get_berita_home();
			$x['pengumuman']=$this->m_pengumuman->get_pengumuman_home();
			$x['program']=$this->m_program->get_program_home();
			$x['tot_assatidz']=$this->db->get('tbl_assatidz')->num_rows();
			$x['tot_anak_asuh']=$this->db->get('anak_asuh')->num_rows();
			$x['tot_files']=$this->db->get('tbl_files')->num_rows();
			$x['tot_program']=$this->db->get('tbl_program')->num_rows();
			$this->load->view('depan/v_home',$x);
	}

}
