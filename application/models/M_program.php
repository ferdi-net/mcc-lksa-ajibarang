<?php
class M_program extends CI_Model{

	function get_all_program(){
		$hsl=$this->db->query("SELECT tbl_program.*,DATE_FORMAT(program_tanggal,'%d/%m/%Y') AS tanggal FROM tbl_program ORDER BY program_id DESC");
		return $hsl;
	}
	function simpan_program($nama_program,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan){
		$author=$this->session->userdata('nama');
		$hsl=$this->db->query("INSERT INTO tbl_program(program_nama,program_deskripsi,program_mulai,program_selesai,program_tempat,program_waktu,program_keterangan,program_author) VALUES ('$nama_program','$deskripsi','$mulai','$selesai','$tempat','$waktu','$keterangan','$author')");
		return $hsl;
	}
	function update_program($kode,$nama_program,$deskripsi,$mulai,$selesai,$tempat,$waktu,$keterangan){
		$author=$this->session->userdata('nama');
		$hsl=$this->db->query("UPDATE tbl_program SET program_nama='$nama_program',program_deskripsi='$deskripsi',program_mulai='$mulai',program_selesai='$selesai',program_tempat='$tempat',program_waktu='$waktu',program_keterangan='$keterangan',program_author='$author' where program_id='$kode'");
		return $hsl;
	}
	function hapus_program($kode){
		$hsl=$this->db->query("DELETE FROM tbl_program WHERE program_id='$kode'");
		return $hsl;
	}

	//front-end
	function get_program_home(){
		$hsl=$this->db->query("SELECT tbl_program.*,DATE_FORMAT(program_tanggal,'%d/%m/%Y') AS tanggal FROM tbl_program ORDER BY program_id DESC limit 3");
		return $hsl;
	}
	function program(){
		$hsl=$this->db->query("SELECT tbl_program.*,DATE_FORMAT(program_tanggal,'%d/%m/%Y') AS tanggal FROM tbl_program ORDER BY program_id DESC");
		return $hsl;
	}
	function program_perpage($offset,$limit){
		$hsl=$this->db->query("SELECT tbl_program.*,DATE_FORMAT(program_tanggal,'%d/%m/%Y') AS tanggal FROM tbl_program ORDER BY program_id DESC limit $offset,$limit");
		return $hsl;
	}


} 