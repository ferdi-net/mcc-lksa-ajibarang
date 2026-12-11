
<?php
class Assatidz extends CI_Controller {

    function __construct() {
        parent::__construct();

        if ($this->session->userdata('masuk') != TRUE) {
            redirect(base_url('administrator'));
        }

        $this->load->model('M_assatidz', 'm_assatidz');
        $this->load->model('m_pengguna');
        $this->load->library('upload');
    }

    function index() {
        $x['data'] = $this->m_assatidz->get_all_assatidz();
        $this->load->view('admin/v_assatidz', $x);
    }

    function simpan_assatidz() {
        $config['upload_path']   = './assets/images/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp';
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        $nip       = strip_tags($this->input->post('xnip'));
        $nama      = strip_tags($this->input->post('xnama'));
        $jenkel    = strip_tags($this->input->post('xjenkel'));
        $tmp_lahir = strip_tags($this->input->post('xtmp_lahir'));
        $tgl_lahir = strip_tags($this->input->post('xtgl_lahir'));
        $mapel     = strip_tags($this->input->post('xmapel'));

        if (!empty($_FILES['filefoto']['name'])) {
            if ($this->upload->do_upload('filefoto')) {
                $gbr = $this->upload->data();

                $config_resize['image_library']  = 'gd2';
                $config_resize['source_image']   = './assets/images/' . $gbr['file_name'];
                $config_resize['create_thumb']   = FALSE;
                $config_resize['maintain_ratio'] = FALSE;
                $config_resize['quality']        = '60%';
                $config_resize['width']          = 300;
                $config_resize['height']         = 300;
                $config_resize['new_image']      = './assets/images/' . $gbr['file_name'];

                $this->load->library('image_lib', $config_resize);
                $this->image_lib->resize();

                $photo = $gbr['file_name'];

                $this->m_assatidz->simpan_assatidz(
                    $nip, $nama, $jenkel, $tmp_lahir,
                    $tgl_lahir, $mapel, $photo
                );

                $this->session->set_flashdata('msg', 'success');
                redirect('admin/assatidz');
            } else {
                $this->session->set_flashdata('msg', 'warning');
                redirect('admin/assatidz');
            }
        } else {
            $this->m_assatidz->simpan_assatidz_tanpa_img(
                $nip, $nama, $jenkel, $tmp_lahir,
                $tgl_lahir, $mapel
            );

            $this->session->set_flashdata('msg', 'success');
            redirect('admin/assatidz');
        }
    }

    function update_assatidz() {
        $config['upload_path']   = './assets/images/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp';
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        $kode      = $this->input->post('kode');
        $nip       = strip_tags($this->input->post('xnip'));
        $nama      = strip_tags($this->input->post('xnama'));
        $jenkel    = strip_tags($this->input->post('xjenkel'));
        $tmp_lahir = strip_tags($this->input->post('xtmp_lahir'));
        $tgl_lahir = strip_tags($this->input->post('xtgl_lahir'));
        $mapel     = strip_tags($this->input->post('xmapel'));

        if (!empty($_FILES['filefoto']['name'])) {
            if ($this->upload->do_upload('filefoto')) {
                $gbr = $this->upload->data();

                $config_resize['image_library']  = 'gd2';
                $config_resize['source_image']   = './assets/images/' . $gbr['file_name'];
                $config_resize['create_thumb']   = FALSE;
                $config_resize['maintain_ratio'] = FALSE;
                $config_resize['quality']        = '60%';
                $config_resize['width']          = 300;
                $config_resize['height']         = 300;
                $config_resize['new_image']      = './assets/images/' . $gbr['file_name'];

                $this->load->library('image_lib', $config_resize);
                $this->image_lib->resize();

                $gambar = $this->input->post('gambar');

                if (!empty($gambar) && file_exists('./assets/images/' . $gambar)) {
                    unlink('./assets/images/' . $gambar);
                }

                $photo = $gbr['file_name'];

                $this->m_assatidz->update_assatidz(
                    $kode, $nip, $nama, $jenkel, $tmp_lahir,
                    $tgl_lahir, $mapel, $photo
                );

                $this->session->set_flashdata('msg', 'info');
                redirect('admin/assatidz');
            } else {
                $this->session->set_flashdata('msg', 'warning');
                redirect('admin/assatidz');
            }
        } else {
            $this->m_assatidz->update_assatidz_tanpa_img(
                $kode, $nip, $nama, $jenkel, $tmp_lahir,
                $tgl_lahir, $mapel
            );

            $this->session->set_flashdata('msg', 'info');
            redirect('admin/assatidz');
        }
    }

    function hapus_assatidz() {
        $kode   = $this->input->post('kode');
        $gambar = $this->input->post('gambar');

        if (!empty($gambar) && file_exists('./assets/images/' . $gambar)) {
            unlink('./assets/images/' . $gambar);
        }

        $this->m_assatidz->hapus_assatidz($kode);

        $this->session->set_flashdata('msg', 'success-hapus');
        redirect('admin/assatidz');
    }
}
