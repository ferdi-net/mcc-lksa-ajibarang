<?php
class program extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_program');
		$this->load->library('upload');
	}


	function index(){
		$x['data']=$this->m_program->get_all_program();
		$this->load->view('admin/v_program',$x);
	}

	function simpan_program(){
		$nama_program=strip_tags($this->input->post('xnama_program'));
		$deskripsi=$this->input->post('xdeskripsi');
		$mulai=$this->input->post('xmulai');
		$selesai=$this->input->post('xselesai');
		$tempat=$this->input->post('xtempat');
		$waktu=$this->input->post('xwaktu');
		$keterangan=$this->input->post('xketerangan');
		$this->m_program->simpan_program($nama_program,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan);
		echo $this->session->set_flashdata('msg','success');
		redirect('admin/program');
	}

	function update_program(){
		$kode=strip_tags($this->input->post('kode'));
		$nama_program=strip_tags($this->input->post('xnama_program'));
		$deskripsi=$this->input->post('xdeskripsi');
		$mulai=$this->input->post('xmulai');
		$selesai=$this->input->post('xselesai');
		$tempat=$this->input->post('xtempat');
		$waktu=$this->input->post('xwaktu');
		$keterangan=$this->input->post('xketerangan');
		$this->m_program->update_program($kode,$nama_program,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan);
		echo $this->session->set_flashdata('msg','info');
		redirect('admin/program');
	}
	function hapus_program(){
		$kode=strip_tags($this->input->post('kode'));
		$this->m_program->hapus_program($kode);
		echo $this->session->set_flashdata('msg','success-hapus');
		redirect('admin/program');
	}

}