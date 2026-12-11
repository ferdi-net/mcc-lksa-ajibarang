<?php 
	
	session_start();
	include("../../config/connection.php");

	// Tambah Data
	if (isset($_POST['tambahData'])) {
		$nisn 				= mysqli_real_escape_string($conn, $_POST['nisn']); 
		$no_kk 				= mysqli_real_escape_string($conn, $_POST['no_kk']); 
		$nik 				= mysqli_real_escape_string($conn, $_POST['nik']); 
		$nama_panggilan		= mysqli_real_escape_string($conn, $_POST['nama_panggilan']); 
		$nama_lengkap		= mysqli_real_escape_string($conn, $_POST['nama_lengkap']); 
		$tempat_lahir		= mysqli_real_escape_string($conn, $_POST['tempat_lahir']); 
		$tanggal_lahir		= mysqli_real_escape_string($conn, $_POST['tanggal_lahir']); 
		$jenis_kelamin		= mysqli_real_escape_string($conn, $_POST['jenis_kelamin']); 
		$agama				= mysqli_real_escape_string($conn, $_POST['agama']); 
		$gol_darah			= mysqli_real_escape_string($conn, $_POST['gol_darah']); 
		$tinggi_badan		= mysqli_real_escape_string($conn, $_POST['tinggi_badan']);
		$berat_badan		= mysqli_real_escape_string($conn, $_POST['berat_badan']); 
		$suku				= mysqli_real_escape_string($conn, $_POST['suku']);
		$bahasa				= mysqli_real_escape_string($conn, $_POST['bahasa']);
		$kewarganegaraan	= mysqli_real_escape_string($conn, $_POST['kewarganegaraan']);
		$status_anak		= mysqli_real_escape_string($conn, $_POST['suku']);
		$anak_ke			= mysqli_real_escape_string($conn, $_POST['anak_ke']);
		$jumlah_saudara		= mysqli_real_escape_string($conn, $_POST['jumlah_saudara']);
		$jenis_tinggal		= mysqli_real_escape_string($conn, $_POST['jenis_tinggal']);
		$alamat_tinggal		= mysqli_real_escape_string($conn, $_POST['alamat_tinggal']);
		$provinsi_tinggal	= mysqli_real_escape_string($conn, $_POST['provinsi_tinggal']);
		$kab_kota_tinggal	= mysqli_real_escape_string($conn, $_POST['kab_kota_tinggal']);
		$kecamatan_tinggal	= mysqli_real_escape_string($conn, $_POST['kecamatan_tinggal']);
		$kelurahan_tinggal	= mysqli_real_escape_string($conn, $_POST['kelurahan_tinggal']);
		$kode_pos			= mysqli_real_escape_string($conn, $_POST['kode_pos']);
		$jarak_ke_sekolah	= mysqli_real_escape_string($conn, $_POST['jarak_ke_sekolah']);
		$riwayat_penyakit	= mysqli_real_escape_string($conn, $_POST['riwayat_penyakit']);
		$tgl_buat 			= date('Y-m-d H:i:s');

		$query = mysqli_query($conn, "INSERT INTO identitas_anak_asuh SET NISN = '$nisn',
																	  No_KK = '$no_kk',
																	  NIK = '$nik',
																	  Nama_Panggilan = '$nama_panggilan',
																	  Nama_Peserta_Didik = '$nama_lengkap',
																	  Tempat_Lahir = '$tempat_lahir',
																	  Tanggal_Lahir = '$tanggal_lahir',
																	  Jenis_Kelamin = '$jenis_kelamin',
																	  Agama = '$agama',
																	  Gol_Darah = '$gol_darah',
																	  Tinggi_Badan = '$tinggi_badan',
																	  Berat_Badan = '$berat_badan',
																	  Suku = '$suku',
																	  Bahasa = '$bahasa',
																	  Kewarganegaraan = '$kewarganegaraan',
																	  Status_Anak = '$status_anak',
																	  Anak_Ke = '$anak_ke',
																	  Jml_Saudara = '$jumlah_saudara',
																	  Jenis_Tinggal = '$jenis_tinggal',
																	  Alamat_Tinggal = '$alamat_tinggal',
																	  Provinsi_Tinggal = '$provinsi_tinggal',
																	  Kab_Kota_Tinggal = '$kab_kota_tinggal',
																	  Kec_Tinggal = '$kecamatan_tinggal',
																	  Kelurahan_Tinggal = '$kelurahan_tinggal',
																	  Kode_POS = '$kode_pos',
																	  Jarak_ke_Sekolah = '$jarak_ke_sekolah',
																	  Riwayat_Penyakit = '$riwayat_penyakit',
																	  tgl_buat = '$tgl_buat' ");

		if($query) {
			$_SESSION['alert'] = '<div class="alert alert-success alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Berhasil</div>
			                          Data berhasil ditambahkan.
			                        </div>
			                      </div>';
			header('Location: ../../view/anak_asuh/tampilData.php');
		} else {
			$_SESSION['alert'] = '<div class="alert alert-danger alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Gagal</div>
			                          Data gagal ditambahkan.
			                        </div>
			                      </div>';
			header('Location: ../../view/anak_asuh/tampilData.php');
		}
	}

	// Ubah Data
	if (isset($_POST['ubahData'])) {
		$id 				= $_POST['id'];
		$nisn 				= mysqli_real_escape_string($conn, $_POST['nisn']); 
		$no_kk 				= mysqli_real_escape_string($conn, $_POST['no_kk']); 
		$nik 				= mysqli_real_escape_string($conn, $_POST['nik']); 
		$nama_panggilan		= mysqli_real_escape_string($conn, $_POST['nama_panggilan']); 
		$nama_lengkap		= mysqli_real_escape_string($conn, $_POST['nama_lengkap']); 
		$tempat_lahir		= mysqli_real_escape_string($conn, $_POST['tempat_lahir']); 
		$tanggal_lahir		= mysqli_real_escape_string($conn, $_POST['tanggal_lahir']); 
		$jenis_kelamin		= mysqli_real_escape_string($conn, $_POST['jenis_kelamin']); 
		$agama				= mysqli_real_escape_string($conn, $_POST['agama']); 
		$gol_darah			= mysqli_real_escape_string($conn, $_POST['gol_darah']); 
		$tinggi_badan		= mysqli_real_escape_string($conn, $_POST['tinggi_badan']);
		$berat_badan		= mysqli_real_escape_string($conn, $_POST['berat_badan']); 
		$suku				= mysqli_real_escape_string($conn, $_POST['suku']);
		$bahasa				= mysqli_real_escape_string($conn, $_POST['bahasa']);
		$kewarganegaraan	= mysqli_real_escape_string($conn, $_POST['kewarganegaraan']);
		$status_anak		= mysqli_real_escape_string($conn, $_POST['suku']);
		$anak_ke			= mysqli_real_escape_string($conn, $_POST['anak_ke']);
		$jumlah_saudara		= mysqli_real_escape_string($conn, $_POST['jumlah_saudara']);
		$jenis_tinggal		= mysqli_real_escape_string($conn, $_POST['jenis_tinggal']);
		$alamat_tinggal		= mysqli_real_escape_string($conn, $_POST['alamat_tinggal']);
		$provinsi_tinggal	= mysqli_real_escape_string($conn, $_POST['provinsi_tinggal']);
		$kab_kota_tinggal	= mysqli_real_escape_string($conn, $_POST['kab_kota_tinggal']);
		$kecamatan_tinggal	= mysqli_real_escape_string($conn, $_POST['kecamatan_tinggal']);
		$kelurahan_tinggal	= mysqli_real_escape_string($conn, $_POST['kelurahan_tinggal']);
		$kode_pos			= mysqli_real_escape_string($conn, $_POST['kode_pos']);
		$jarak_ke_sekolah	= mysqli_real_escape_string($conn, $_POST['jarak_ke_sekolah']);
		$riwayat_penyakit	= mysqli_real_escape_string($conn, $_POST['riwayat_penyakit']);

		$query = mysqli_query($conn, "UPDATE identitas_anak_asuh SET NISN = '$nisn',
																 No_KK = '$no_kk',
																 NIK = '$nik',
																 Nama_Panggilan = '$nama_panggilan',
																 Nama_Peserta_Didik = '$nama_lengkap',
																 Tempat_Lahir = '$tempat_lahir',
																 Tanggal_Lahir = '$tanggal_lahir',
																 Jenis_Kelamin = '$jenis_kelamin',
																 Agama = '$agama',
																 Gol_Darah = '$gol_darah',
																 Tinggi_Badan = '$tinggi_badan',
																 Berat_Badan = '$berat_badan',
																 Suku = '$suku',
																 Bahasa = '$bahasa',
																 Kewarganegaraan = '$kewarganegaraan',
																 Status_Anak = '$status_anak',
																 Anak_Ke = '$anak_ke',
																 Jml_Saudara = '$jumlah_saudara',
																 Jenis_Tinggal = '$jenis_tinggal',
																 Alamat_Tinggal = '$alamat_tinggal',
																 Provinsi_Tinggal = '$provinsi_tinggal',
																 Kab_Kota_Tinggal = '$kab_kota_tinggal',
																 Kec_Tinggal = '$kecamatan_tinggal',
																 Kelurahan_Tinggal = '$kelurahan_tinggal',
																 Kode_POS = '$kode_pos',
																 Jarak_ke_Sekolah = '$jarak_ke_sekolah',
																 Riwayat_Penyakit = '$riwayat_penyakit',
																 tgl_buat = '$tgl_buat'  
									  					WHERE Id_Identitas_anak_asuh = '$id' ") or die(mysqli_error($conn));

		if($query) {
			$_SESSION['alert'] = '<div class="alert alert-success alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Berhasil</div>
			                          Data berhasil diubah.
			                        </div>
			                      </div>';
			header('Location: ../../view/anak_asuh/tampilData.php');
		} else {
			$_SESSION['alert'] = '<div class="alert alert-danger alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Gagal</div>
			                          Data gagal diubah.
			                        </div>
			                      </div>';
			header('Location: ../../view/anak_asuh/tampilData.php');
		}
	}

	// Hapus Data
	if (isset($_GET['hapusData'])) {
		$id = $_GET['hapusData'];

		$query = mysqli_query($conn, "DELETE FROM identitas_anak_asuh WHERE Id_Identitas_anak_asuh = $id");

		if($query) {
			$_SESSION['alert'] = '<div class="alert alert-success alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Berhasil</div>
			                          Data berhasil dihapus.
			                        </div>
			                      </div>';
			header('Location: ../../view/anak_asuh/tampilData.php');
		} else {
			$_SESSION['alert'] = '<div class="alert alert-danger alert-has-icon" id="alert">
			                        <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
			                        <div class="alert-body">
			                          <button class="close" data-dismiss="alert">
			                            <span>×</span>
			                          </button>
			                          <div class="alert-title">Gagal</div>
			                          Data gagal dihapus.
			                        </div>
			                      </div>';
			header('Location: ../../view/anak_asuh/tampilData.php');
		}
	}
	// =====================================================
	// LOGIN CALON ANAK ASUH
	// =====================================================

	if (isset($_POST['loginCalonAnakAsuh'])) {

		$nik = trim($_POST['nik'] ?? '');
		$password = $_POST['password'] ?? '';

		// Validasi input
		if ($nik === '' || $password === '') {

			$_SESSION['alert'] = '
				<div class="alert alert-danger alert-has-icon" id="alert">
					<div class="alert-icon">
						<i class="fas fa-exclamation-circle"></i>
					</div>

					<div class="alert-body">

						<button class="close" data-dismiss="alert">
							<span>×</span>
						</button>

						<div class="alert-title">
							Gagal
						</div>

						NIK dan password wajib diisi.

					</div>
				</div>
			';

			header('Location: ../../view/halaman/login.php');
			exit;
		}


		// Cari data peserta berdasarkan NIK
		$stmt = $conn->prepare("
			SELECT
				s.Id_Identitas_anak_asuh,
				s.NIK,
				s.Nama_Peserta_Didik,
				a.id_administrasi,
				a.nomor_pendaftaran,
				a.status_pendaftaran
			FROM identitas_anak_asuh s
			INNER JOIN akun_peserta ap
				ON ap.id_identitas_anak_asuh = s.Id_Identitas_anak_asuh
			INNER JOIN administrasi a
				ON a.id_identitas_anak_asuh = s.Id_Identitas_anak_asuh
			WHERE s.NIK = ?
			  AND ap.status_akun = 'aktif'
			LIMIT 1
		");
		if (!$stmt) {
    die("Prepare gagal: " . $conn->error);
}

if (!$stmt->bind_param("s", $nik)) {
    die("Gagal mengikat parameter NIK: " . $stmt->error);
}

if (!$stmt->execute()) {
    die("Execute gagal: " . $stmt->error);
}

$hasil = $stmt->get_result();

if (!$hasil) {
    die("Gagal mengambil hasil login: " . $stmt->error);
}


		// NIK ditemukan
		if ($hasil->num_rows > 0) {

			$data = $hasil->fetch_assoc();


			// Ambil password yang tersimpan
			$stmt_password = $conn->prepare("
				SELECT password
				FROM akun_peserta
				WHERE id_identitas_anak_asuh = ?
				  AND status_akun = 'aktif'
				LIMIT 1
			");

			$stmt_password->bind_param(
				"i",
				$data['Id_Identitas_anak_asuh']
			);

			$stmt_password->execute();

			$hasil_password = $stmt_password->get_result();


			if ($hasil_password->num_rows > 0) {

				$akun = $hasil_password->fetch_assoc();
				// Periksa password
				if (password_verify($password, $akun['password'])) {
					// Simpan session peserta
					$_SESSION['peserta_login'] = true;

					$_SESSION['id_peserta'] =
						$data['Id_Identitas_anak_asuh'];

					$_SESSION['nikPeserta'] =
						$data['NIK'];

					$_SESSION['namaPeserta'] =
						$data['Nama_Peserta_Didik'];

					$_SESSION['nomorPendaftaran'] =
						$data['nomor_pendaftaran'];

					$_SESSION['statusPendaftaran'] =
						$data['status_pendaftaran'];


					// Redirect ke halaman status peserta
					header(
						'Location: ../../view/halaman/statusPendaftaran.php'
					);

					exit;

				} else {

					$_SESSION['alert'] = '
						<div class="alert alert-danger alert-has-icon" id="alert">

							<div class="alert-icon">
								<i class="fas fa-lock"></i>
							</div>

							<div class="alert-body">

								<button class="close" data-dismiss="alert">
									<span>×</span>
								</button>

								<div class="alert-title">
									Gagal Login
								</div>

								NIK atau password salah.

							</div>

						</div>
					';

					header(
						'Location: ../../view/halaman/login.php'
					);

					exit;
				}
			}

		} else {

			$_SESSION['alert'] = '
				<div class="alert alert-danger alert-has-icon" id="alert">

					<div class="alert-icon">
						<i class="fas fa-user-times"></i>
					</div>

					<div class="alert-body">

						<button class="close" data-dismiss="alert">
							<span>×</span>
						</button>

						<div class="alert-title">
							Gagal Login
						</div>

						NIK atau password salah.

					</div>

				</div>
			';

			header(
				'Location: ../../view/halaman/login.php'
			);

			exit;
		}
	}
?>