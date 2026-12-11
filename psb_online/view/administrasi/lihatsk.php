
<?php
session_start();

if (!isset($_SESSION['idne'])) {
    header('Location: ../login/index.php');
    exit;
}

$lokasiKoneksi = [
    __DIR__ . '/../../connection.php',
    __DIR__ . '/../../config/connection.php',
    __DIR__ . '/../../config/koneksi.php',
    __DIR__ . '/../../controller/connection.php',
    __DIR__ . '/../../controller/koneksi.php',
    __DIR__ . '/../connection.php',
    __DIR__ . '/../config/connection.php',
];

$fileKoneksi = false;

foreach ($lokasiKoneksi as $lokasi) {
    if (is_file($lokasi)) {
        $fileKoneksi = $lokasi;
        break;
    }
}

if (!$fileKoneksi) {
    http_response_code(500);
    exit('File koneksi database tidak ditemukan.');
}

require_once $fileKoneksi;

if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    exit('Variabel koneksi $conn tidak tersedia.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID calon anak asuh tidak valid.');
}

$sql = "SELECT dokumen_surat_keterangan
        FROM identitas_anak_asuh
        WHERE Id_Identitas_anak_asuh = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    exit('Query database gagal dijalankan.');
}

$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($namaDokumen);

if (!$stmt->fetch()) {
    $stmt->close();
    http_response_code(404);
    exit('Data calon anak asuh tidak ditemukan.');
}

$stmt->close();

if (empty($namaDokumen) || basename($namaDokumen) !== $namaDokumen) {
    http_response_code(404);
    exit('Dokumen SK belum diunggah.');
}

$folder = realpath(__DIR__ . '/../../uploads/dokumen_kelayakan');

if ($folder === false) {
    http_response_code(404);
    exit('Folder dokumen SK tidak ditemukan.');
}

$file = realpath($folder . DIRECTORY_SEPARATOR . $namaDokumen);

if ($file === false || !is_file($file) || dirname($file) !== $folder) {
    http_response_code(404);
    exit('File SK tidak ditemukan di folder upload.');
}

if (!class_exists('finfo')) {
    http_response_code(500);
    exit('Fitur pemeriksaan tipe file tidak tersedia.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file);

$tipeDiizinkan = [
    'application/pdf',
    'image/jpeg',
    'image/png'
];

if (!in_array($mime, $tipeDiizinkan, true)) {
    http_response_code(415);
    exit('Format dokumen tidak didukung.');
}

// Kirim dokumen asli saat parameter file=1 digunakan.
if (isset($_GET['file']) && $_GET['file'] === '1') {
    if (ob_get_length()) {
        ob_clean();
    }

    if (!is_readable($file)) {
        http_response_code(500);
        exit('File ditemukan tetapi tidak dapat dibaca oleh PHP.');
    }

    header('Content-Type: ' . $mime);
    header('Content-Disposition: inline; filename="' . basename($namaDokumen) . '"');
    header('Content-Length: ' . filesize($file));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');

    readfile($file);
    exit;
}

// URL halaman lihat SK saat ini.
$self = $_SERVER['SCRIPT_NAME'];
$urlDokumen = $self . '?id=' . (int) $id . '&file=1';

$title = "Lihat Surat Keterangan";
require("../template/header.php");
?>

<section class="section">
    <div class="section-header">
        <h1>Dokumen Surat Keterangan</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item"><a href="tampilData.php">Administrasi</a></div>
            <div class="breadcrumb-item active">Lihat SK</div>
        </div>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Dokumen Surat Keterangan</h4>
                <a href="javascript:void(0)" onclick="kembali();" class="btn btn-success btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <?php if ($mime === 'application/pdf'): ?>
                    <iframe
                        src="<?= htmlspecialchars($urlDokumen, ENT_QUOTES, 'UTF-8'); ?>"
                        title="Dokumen Surat Keterangan"
                        style="width: 100%; height: 75vh; border: 1px solid #dee2e6; border-radius: 4px; background: #fff;">
                    </iframe>
                <?php else: ?>
                    <div class="text-center" style="overflow: auto;">
                        <img
                            src="<?= htmlspecialchars($urlDokumen, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="Dokumen Surat Keterangan"
                            class="img-fluid rounded border"
                            style="max-height: 75vh; object-fit: contain;"
                            onerror="this.alt='Dokumen gagal dimuat. Periksa URL file dan respons server.'">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
    function kembali() {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            window.location.href = 'tampilData.php';
        }
    }
</script>

<?php
require("../template/footer.php");
?>
