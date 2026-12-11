
<?php
class M_assatidz extends CI_Model {

    function get_all_assatidz() {
        return $this->db->get('tbl_assatidz');
    }

    function simpan_assatidz($nip, $nama, $jenkel, $tmp_lahir, $tgl_lahir, $mapel, $photo) {
        $data = array(
            'assatidz_nip'       => $nip,
            'assatidz_nama'      => $nama,
            'assatidz_jenkel'    => $jenkel,
            'assatidz_tmp_lahir' => $tmp_lahir,
            'assatidz_tgl_lahir' => $tgl_lahir,
            'assatidz_mapel'     => $mapel,
            'assatidz_photo'     => $photo
        );

        return $this->db->insert('tbl_assatidz', $data);
    }

    function simpan_assatidz_tanpa_img($nip, $nama, $jenkel, $tmp_lahir, $tgl_lahir, $mapel) {
        $data = array(
            'assatidz_nip'       => $nip,
            'assatidz_nama'      => $nama,
            'assatidz_jenkel'    => $jenkel,
            'assatidz_tmp_lahir' => $tmp_lahir,
            'assatidz_tgl_lahir' => $tgl_lahir,
            'assatidz_mapel'     => $mapel
        );

        return $this->db->insert('tbl_assatidz', $data);
    }

    function update_assatidz($kode, $nip, $nama, $jenkel, $tmp_lahir, $tgl_lahir, $mapel, $photo) {
        $data = array(
            'assatidz_nip'       => $nip,
            'assatidz_nama'      => $nama,
            'assatidz_jenkel'    => $jenkel,
            'assatidz_tmp_lahir' => $tmp_lahir,
            'assatidz_tgl_lahir' => $tgl_lahir,
            'assatidz_mapel'     => $mapel,
            'assatidz_photo'     => $photo
        );

        return $this->db->where('assatidz_id', $kode)
                        ->update('tbl_assatidz', $data);
    }

    function update_assatidz_tanpa_img($kode, $nip, $nama, $jenkel, $tmp_lahir, $tgl_lahir, $mapel) {
        $data = array(
            'assatidz_nip'       => $nip,
            'assatidz_nama'      => $nama,
            'assatidz_jenkel'    => $jenkel,
            'assatidz_tmp_lahir' => $tmp_lahir,
            'assatidz_tgl_lahir' => $tgl_lahir,
            'assatidz_mapel'     => $mapel
        );

        return $this->db->where('assatidz_id', $kode)
                        ->update('tbl_assatidz', $data);
    }

    function hapus_assatidz($kode) {
        return $this->db->where('assatidz_id', $kode)
                        ->delete('tbl_assatidz');
    }

    // Front-end
    function assatidz() {
        return $this->db->get('tbl_assatidz');
    }

    function assatidz_perpage($offset, $limit) {
        return $this->db->get('tbl_assatidz', $limit, $offset);
    }
}
