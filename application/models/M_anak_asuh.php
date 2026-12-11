
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_anak_asuh extends CI_Model
{
    function get_all_anak_asuh()
    {
        $sql = "
            SELECT
                aa.anak_asuh_id,
                aa.anak_asuh_nis,
                aa.anak_asuh_nama,
                aa.anak_asuh_jenkel,
                aa.anak_asuh_kelas_id,
                aa.anak_asuh_photo,
                ba.biodata_id,
                ba.nomor_urut,
                ba.nama_lengkap,
                ba.tempat_lahir,
                ba.tanggal_lahir,
                ba.nik,
                ba.no_kk,
                ba.alamat_lengkap,
                ba.nama_ibu,
                ba.nama_ayah,
                ba.wali,
                ba.tanggal_masuk_panti,
                ba.akte,
                ba.kip,
                ba.kis,
                ba.status_klayan,
                ba.pendidikan,
                ba.kelas,
                tk.kelas_nama
            FROM anak_asuh aa
            LEFT JOIN tbl_biodata_anak ba
                ON ba.anak_asuh_id = aa.anak_asuh_id
            LEFT JOIN tbl_kelas tk
                ON aa.anak_asuh_kelas_id = tk.kelas_id
            ORDER BY
                CASE WHEN ba.nomor_urut IS NULL THEN 1 ELSE 0 END,
                ba.nomor_urut ASC,
                aa.anak_asuh_id ASC
        ";

        return $this->db->query($sql);
    }

    
public function simpan_anak_asuh_lengkap($data)
{
    $this->db->trans_begin();

    // Simpan data dasar ke tabel anak_asuh.
    $induk = array(
        'anak_asuh_nis'      => null,
        'anak_asuh_nama'     => $data['nama_lengkap'],
        'anak_asuh_jenkel'   => null,
        'anak_asuh_kelas_id' => null,
        'anak_asuh_photo'    => null
    );

    $this->db->insert('anak_asuh', $induk);

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        return FALSE;
    }

    $anakAsuhId = $this->db->insert_id();

    if (!$anakAsuhId) {
        $this->db->trans_rollback();
        return FALSE;
    }

    // Simpan biodata lengkap dan hubungkan dengan data induk.
    $biodata = array(
        'anak_asuh_id'        => $anakAsuhId,
        'nomor_urut'          => $data['nomor_urut'],
        'nama_lengkap'        => $data['nama_lengkap'],
        'tempat_lahir'        => $data['tempat_lahir'],
        'tanggal_lahir'       => $data['tanggal_lahir'],
        'nik'                 => $data['nik'],
        'no_kk'               => $data['no_kk'],
        'alamat_lengkap'      => $data['alamat_lengkap'],
        'nama_ibu'            => $data['nama_ibu'],
        'nama_ayah'           => $data['nama_ayah'],
        'wali'                => $data['wali'],
        'tanggal_masuk_panti' => $data['tanggal_masuk_panti'],
        'akte'                => $data['akte'],
        'kip'                 => $data['kip'],
        'kis'                 => $data['kis'],
        'status_klayan'       => $data['status_klayan'],
        'pendidikan'          => $data['pendidikan'],
        'kelas'               => $data['kelas']
    );

    $this->db->insert('tbl_biodata_anak', $biodata);

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        return FALSE;
    }

    $this->db->trans_commit();
    return TRUE;
}

    function simpan_anak_asuh_tanpa_img($nis, $nama, $jenkel, $kelas)
    {
        $data = array(
            'anak_asuh_nis'      => $nis,
            'anak_asuh_nama'     => $nama,
            'anak_asuh_jenkel'   => $jenkel,
            'anak_asuh_kelas_id' => $kelas
        );

        return $this->db->insert('anak_asuh', $data);
    }

    function update_anak_asuh($kode, $nis, $nama, $jenkel, $kelas, $photo)
    {
        $data = array(
            'anak_asuh_nis'      => $nis,
            'anak_asuh_nama'     => $nama,
            'anak_asuh_jenkel'   => $jenkel,
            'anak_asuh_kelas_id' => $kelas,
            'anak_asuh_photo'    => $photo
        );

        $this->db->where('anak_asuh_id', $kode);
        return $this->db->update('anak_asuh', $data);
    }

    function update_anak_asuh_tanpa_img($kode, $nis, $nama, $jenkel, $kelas)
    {
        $data = array(
            'anak_asuh_nis'      => $nis,
            'anak_asuh_nama'     => $nama,
            'anak_asuh_jenkel'   => $jenkel,
            'anak_asuh_kelas_id' => $kelas
        );

        $this->db->where('anak_asuh_id', $kode);
        return $this->db->update('anak_asuh', $data);
    }

    function hapus_anak_asuh($kode)
    {
        $this->db->where('anak_asuh_id', $kode);
        return $this->db->delete('anak_asuh');
    }

    function anak_asuh()
{
    $this->db->from('tbl_biodata_anak ba');
    $this->db->join(
        'anak_asuh aa',
        'aa.anak_asuh_id = ba.anak_asuh_id',
        'inner'
    );

    return $this->db->get();
}

    function anak_asuh_perpage($offset, $limit)
{
    $this->db->select('
        ba.biodata_id,
        ba.nomor_urut,
        ba.nama_lengkap,
        ba.tempat_lahir,
        ba.tanggal_lahir,
        ba.status_klayan,
        ba.pendidikan,
        ba.kelas,
        aa.anak_asuh_id
    ');

    $this->db->from('tbl_biodata_anak ba');
    $this->db->join(
        'anak_asuh aa',
        'aa.anak_asuh_id = ba.anak_asuh_id',
        'inner'
    );

    $this->db->order_by('ba.nomor_urut', 'ASC');
    $this->db->limit((int) $limit, (int) $offset);

    return $this->db->get();
}

    function import_satu_anak_asuh($data)
    {
        // Cek NIK terlebih dahulu jika tersedia.
        if (!empty($data['nik'])) {
            $cekNIK = $this->db
                ->get_where('tbl_biodata_anak', array('nik' => $data['nik']))
                ->num_rows();

            if ($cekNIK > 0) {
                return 'duplikat';
            }
        }

        // Cari data induk dengan nama yang sama.
        $induk = $this->db
            ->get_where('anak_asuh', array(
                'anak_asuh_nama' => $data['nama_lengkap']
            ))
            ->row();

        if ($induk) {
            $anakAsuhId = $induk->anak_asuh_id;

            // Jika data induk sudah mempunyai biodata, jangan gandakan.
            $cekBiodata = $this->db
                ->get_where('tbl_biodata_anak', array(
                    'anak_asuh_id' => $anakAsuhId
                ))
                ->num_rows();

            if ($cekBiodata > 0) {
                return 'duplikat';
            }
        } else {
            // Buat data induk jika belum tersedia.
            $indukBaru = array(
                'anak_asuh_nis'      => null,
                'anak_asuh_nama'     => $data['nama_lengkap'],
                'anak_asuh_jenkel'   => null,
                'anak_asuh_kelas_id' => null,
                'anak_asuh_photo'    => null
            );

            if (!$this->db->insert('anak_asuh', $indukBaru)) {
                return false;
            }

            $anakAsuhId = $this->db->insert_id();

            if (!$anakAsuhId) {
                return false;
            }
        }

        // Siapkan biodata dan hubungkan dengan data induk.
        $biodata = array(
            'anak_asuh_id'        => $anakAsuhId,
            'nomor_urut'          => isset($data['nomor_urut']) ? $data['nomor_urut'] : null,
            'nama_lengkap'        => $data['nama_lengkap'],
            'tempat_lahir'        => $data['tempat_lahir'],
            'tanggal_lahir'       => $data['tanggal_lahir'],
            'nik'                 => $data['nik'],
            'no_kk'               => $data['no_kk'],
            'alamat_lengkap'      => $data['alamat_lengkap'],
            'nama_ibu'            => $data['nama_ibu'],
            'nama_ayah'           => $data['nama_ayah'],
            'wali'                => $data['wali'],
            'tanggal_masuk_panti' => $data['tanggal_masuk_panti'],
            'akte'                => $data['akte'],
            'kip'                 => $data['kip'],
            'kis'                 => $data['kis'],
            'status_klayan'       => $data['status_klayan'],
            'pendidikan'          => $data['pendidikan'],
            'kelas'               => $data['kelas']
        );

        if (!$this->db->insert('tbl_biodata_anak', $biodata)) {
            return false;
        }

        return true;
    }

public function update_biodata_anak_asuh($anakAsuhId, $data)
{
    $this->db->trans_begin();

    // Perbarui nama pada tabel induk.
    $this->db->where('anak_asuh_id', $anakAsuhId);
    $this->db->update('anak_asuh', array(
        'anak_asuh_nama' => $data['nama_lengkap']
    ));

    // Perbarui biodata lengkap.
    $biodata = $data;

    $this->db->where('anak_asuh_id', $anakAsuhId);
    $cek = $this->db->get('tbl_biodata_anak')->num_rows();

    if ($cek > 0) {
        $this->db->where('anak_asuh_id', $anakAsuhId);
        $this->db->update('tbl_biodata_anak', $biodata);
    } else {
        $biodata['anak_asuh_id'] = $anakAsuhId;
        $this->db->insert('tbl_biodata_anak', $biodata);
    }

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        return FALSE;
    }

    $this->db->trans_commit();
    return TRUE;
}

}
