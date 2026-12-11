<?php
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
class anak_asuh extends CI_Controller{
	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            $url=base_url('administrator');
            redirect($url);
        };
		$this->load->model('m_anak_asuh');
		$this->load->model('m_pengguna');
		$this->load->model('m_kelas');
		$this->load->library('upload');
	}


	function index()
{
    $this->session->unset_userdata('msg');

    $x['kelas'] = $this->m_kelas->get_all_kelas();
    $x['data'] = $this->m_anak_asuh->get_all_anak_asuh();

    $this->load->view('admin/v_anak_asuh', $x);
}
	
	

public function simpan_anak_asuh()
{
    $data = array(
        'nomor_urut'          => $this->input->post('nomor_urut', TRUE),
        'nama_lengkap'        => trim($this->input->post('nama_lengkap', TRUE)),
        'tempat_lahir'        => $this->input->post('tempat_lahir', TRUE),
        'tanggal_lahir'       => $this->input->post('tanggal_lahir', TRUE),
        'nik'                 => $this->input->post('nik', TRUE),
        'no_kk'               => $this->input->post('no_kk', TRUE),
        'alamat_lengkap'      => $this->input->post('alamat_lengkap', TRUE),
        'nama_ibu'            => $this->input->post('nama_ibu', TRUE),
        'nama_ayah'           => $this->input->post('nama_ayah', TRUE),
        'wali'                => $this->input->post('wali', TRUE),
        'tanggal_masuk_panti' => $this->input->post('tanggal_masuk_panti', TRUE),
        'akte'                => $this->input->post('akte', TRUE),
        'kip'                 => $this->input->post('kip', TRUE),
        'kis'                 => $this->input->post('kis', TRUE),
        'status_klayan'       => $this->input->post('status_klayan', TRUE),
        'pendidikan'          => $this->input->post('pendidikan', TRUE),
        'kelas'               => $this->input->post('kelas', TRUE)
    );

    if ($data['nama_lengkap'] === '') {
        $this->session->set_flashdata('msg', 'Nama lengkap wajib diisi.');
        redirect('admin/anak_asuh');
        return;
    }

    $hasil = $this->m_anak_asuh->simpan_anak_asuh_lengkap($data);

    if ($hasil) {
        $this->session->set_flashdata('msg', 'Data anak asuh berhasil ditambahkan.');
    } else {
        $this->session->set_flashdata('msg', 'Data anak asuh gagal disimpan. Periksa log aplikasi.');
    }

    redirect('admin/anak_asuh');
}



		function hapus_anak_asuh()
	{
		$kode = $this->input->post('kode');
		$gambar = $this->input->post('gambar');

		// Hapus foto hanya jika nama file foto tersedia.
		if (!empty($gambar)) {
			$path = './assets/images/' . basename($gambar);

			if (is_file($path)) {
				unlink($path);
			}
		}

		$this->m_anak_asuh->hapus_anak_asuh($kode);

		$this->session->set_flashdata(
			'msg',
			'Data anak asuh berhasil dihapus.'
		);

		redirect('admin/anak_asuh');
	}
	public function import_excel()
	{
		if (empty($_FILES['file_excel']['name'])) {
			$this->session->set_flashdata('msg', 'Silakan pilih file Excel terlebih dahulu.');
			redirect('admin/anak_asuh');
			return;
		}

		$file = $_FILES['file_excel'];

		$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

		if ($extension !== 'xlsx') {
			$this->session->set_flashdata('msg', 'Format file harus Excel .xlsx.');
			redirect('admin/anak_asuh');
			return;
		}

		if ($file['error'] !== UPLOAD_ERR_OK) {
			$this->session->set_flashdata('msg', 'Upload file gagal. Silakan coba kembali.');
			redirect('admin/anak_asuh');
			return;
		}

		if ($file['size'] > 5 * 1024 * 1024) {
			$this->session->set_flashdata('msg', 'Ukuran file maksimal 5 MB.');
			redirect('admin/anak_asuh');
			return;
		}

		$autoload = FCPATH . 'vendor/autoload.php';

		if (!file_exists($autoload)) {
			$this->session->set_flashdata('msg', 'Library PhpSpreadsheet tidak ditemukan.');
			redirect('admin/anak_asuh');
			return;
		}

		require_once $autoload;

		try {
			$spreadsheet = IOFactory::load($file['tmp_name']);
			$sheet = $spreadsheet->getActiveSheet();

			$highestRow = $sheet->getHighestDataRow();
			$rows = array();

			// Data dimulai dari baris 7, kolom A sampai Q.
			for ($row = 7; $row <= $highestRow; $row++) {

				$nama = trim((string) $sheet->getCell('B' . $row)->getFormattedValue());

				if ($nama === '') {
					continue;
				}

				$tanggalLahir = $this->konversi_tanggal_excel(
					$sheet->getCell('D' . $row)->getValue()
				);

				$tanggalMasuk = $this->konversi_tanggal_excel(
					$sheet->getCell('K' . $row)->getValue()
				);

				if (mb_strlen($nama) > 100) {
					throw new Exception(
						'Nama pada baris Excel ' . $row .
						' melebihi batas 100 karakter.'
					);
				}

				$rows[] = array(
					'nomor_urut'         => $sheet->getCell('A' . $row)->getFormattedValue(),
					'nama_lengkap'       => $nama,
					'tempat_lahir'       => trim((string) $sheet->getCell('C' . $row)->getFormattedValue()),
					'tanggal_lahir'      => $tanggalLahir,
					'nik'                => trim((string) $sheet->getCell('E' . $row)->getFormattedValue()),
					'no_kk'              => trim((string) $sheet->getCell('F' . $row)->getFormattedValue()),
					'alamat_lengkap'     => trim((string) $sheet->getCell('G' . $row)->getFormattedValue()),
					'nama_ibu'           => trim((string) $sheet->getCell('H' . $row)->getFormattedValue()),
					'nama_ayah'          => trim((string) $sheet->getCell('I' . $row)->getFormattedValue()),
					'wali'               => trim((string) $sheet->getCell('J' . $row)->getFormattedValue()),
					'tanggal_masuk_panti'=> $tanggalMasuk,
					'akte'               => trim((string) $sheet->getCell('L' . $row)->getFormattedValue()),
					'kip'                => trim((string) $sheet->getCell('M' . $row)->getFormattedValue()),
					'kis'                => trim((string) $sheet->getCell('N' . $row)->getFormattedValue()),
					'status_klayan'      => trim((string) $sheet->getCell('O' . $row)->getFormattedValue()),
					'pendidikan'         => trim((string) $sheet->getCell('P' . $row)->getFormattedValue()),
                'kelas'              => trim((string) $sheet->getCell('Q' . $row)->getFormattedValue())
            );
        }

        if (empty($rows)) {
            throw new Exception('Tidak ditemukan data anak asuh pada baris 7 dan seterusnya.');
        }

        $this->db->trans_begin();

        $berhasil = 0;
        $duplikat = 0;

        foreach ($rows as $data) {
            $hasil = $this->m_anak_asuh->import_satu_anak_asuh($data);

            if ($hasil === 'duplikat') {
                $duplikat++;
            } else {
                $berhasil++;
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            throw new Exception('Gagal menyimpan data ke database.');
        }

        $this->db->trans_commit();

        $pesan = 'Import selesai. Berhasil: ' . $berhasil .
                 ' data. Duplikat dilewati: ' . $duplikat . ' data.';

        $this->session->set_flashdata('msg', $pesan);

    } catch (Throwable $e) {

        if ($this->db->trans_status() !== FALSE) {
            $this->db->trans_rollback();
        }

        log_message('error', 'Import Anak Asuh: ' . $e->getMessage());

        $this->session->set_flashdata(
            'msg',
            'Import gagal: ' . $e->getMessage()
        );
    }

    redirect('admin/anak_asuh');
}


private function konversi_tanggal_excel($value)
{
    if ($value === null || $value === '') {
        return null;
    }

    if (is_numeric($value)) {
        return Date::excelToDateTimeObject($value)->format('Y-m-d');
    }

    $timestamp = strtotime((string) $value);

    if ($timestamp === false) {
        throw new Exception('Format tanggal Excel tidak valid: ' . $value);
    }

    return date('Y-m-d', $timestamp);
}

public function update_anak_asuh()
{
    $kode = (int) $this->input->post('kode');

    if ($kode <= 0) {
        $this->session->set_flashdata('msg', 'ID anak asuh tidak valid.');
        redirect('admin/anak_asuh');
        return;
    }

    $data = array(
        'nomor_urut'          => $this->input->post('nomor_urut', TRUE),
        'nama_lengkap'        => trim($this->input->post('nama_lengkap', TRUE)),
        'tempat_lahir'        => $this->input->post('tempat_lahir', TRUE),
        'tanggal_lahir'       => $this->input->post('tanggal_lahir', TRUE),
        'nik'                 => $this->input->post('nik', TRUE),
        'no_kk'                => $this->input->post('no_kk', TRUE),
        'alamat_lengkap'      => $this->input->post('alamat_lengkap', TRUE),
        'nama_ibu'            => $this->input->post('nama_ibu', TRUE),
        'nama_ayah'           => $this->input->post('nama_ayah', TRUE),
        'wali'                => $this->input->post('wali', TRUE),
        'tanggal_masuk_panti' => $this->input->post('tanggal_masuk_panti', TRUE),
        'akte'                => $this->input->post('akte', TRUE),
        'kip'                 => $this->input->post('kip', TRUE),
        'kis'                 => $this->input->post('kis', TRUE),
        'status_klayan'       => $this->input->post('status_klayan', TRUE),
        'pendidikan'          => $this->input->post('pendidikan', TRUE),
        'kelas'               => $this->input->post('kelas', TRUE)
    );

    if ($data['nama_lengkap'] === '') {
        $this->session->set_flashdata('msg', 'Nama lengkap wajib diisi.');
        redirect('admin/anak_asuh');
        return;
    }

    $hasil = $this->m_anak_asuh->update_biodata_anak_asuh($kode, $data);

    if ($hasil) {
        $this->session->set_flashdata('msg', 'Data anak asuh berhasil diperbarui.');
    } else {
        $this->session->set_flashdata('msg', 'Data anak asuh gagal diperbarui.');
    }

    redirect('admin/anak_asuh');
}

}