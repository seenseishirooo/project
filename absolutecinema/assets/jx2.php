<?php
// koneksi ke database MariaDB
session_start();
include '../assets/func.php';

$air = new klas_air;
$koneksi = $air->koneksi();

if (isset($_POST['p'])) {
    $p = $_POST['p'];

    if ($p == "dashboard") {
        $bln = $_POST['t'];
        $level = $_POST['l'];
        $user = $_POST['y'];
        $data = [];

        if (in_array($level, ['admin', 'bendahara', 'petugas'])) {
            // Summary
            $q1 = mysqli_query($koneksi, "SELECT COUNT(username) as jml_pelanggan FROM user WHERE level='warga'");
            $d1 = mysqli_fetch_assoc($q1);

            $q2 = mysqli_query($koneksi, "SELECT SUM(pemakaian) as jml_pemakaian FROM pemakaian WHERE tgl LIKE '$bln%'");
            $d2 = mysqli_fetch_assoc($q2);

            $q3 = mysqli_query($koneksi, "SELECT COUNT(username) as sdh_dicatat FROM pemakaian WHERE tgl LIKE '$bln%'");
            $d3 = mysqli_fetch_assoc($q3);

            $q4 = mysqli_query($koneksi, "SELECT SUM(tagihan) as jml_tagihan FROM pemakaian WHERE tgl LIKE '$bln%' AND status = 'lunas'");
            $d4 = mysqli_fetch_assoc($q4);

            $q5 = mysqli_query($koneksi, "SELECT 
                SUM(status = 'LUNAS') as jml_lunas,
                SUM(status != 'LUNAS') as jml_belum
                FROM pemakaian
                WHERE tgl LIKE '$bln%'");
            $d5 = mysqli_fetch_assoc($q5);

            $data['summary'] = [
                'jml_pelanggan' => $d1['jml_pelanggan'],
                'jml_pemakaian' => $d2['jml_pemakaian'],
                'sdh_dicatat'   => $d3['sdh_dicatat'],
                'jml_tagihan'   => $d4['jml_tagihan'],
                'jml_lunas'     => $d5['jml_lunas'],
                'jml_belum'     => $d5['jml_belum']
            ];
        }

        // Data warga
        if ($level == 'warga') {
            $q = mysqli_query($koneksi, "SELECT 
                DAY(tgl) as hari,
                DATE_FORMAT(tgl, '%d/%m/%Y') as tgl_lengkap,
                waktu,
                pemakaian,
                tagihan,
                status
                FROM pemakaian 
                WHERE username = '$user' AND tgl LIKE '$bln%' 
                ORDER BY tgl DESC, waktu DESC 
                LIMIT 1");
            $d6 = mysqli_fetch_assoc($q);

            $q7 = mysqli_query($koneksi, "SELECT SUM(tagihan) as total_tagihan FROM pemakaian WHERE status='BELUM LUNAS' AND username='$user'");
            $q8 = mysqli_query($koneksi, "SELECT SUM(pemakaian) as total_pemakaian FROM pemakaian WHERE username='$user'");

            $d7 = mysqli_fetch_assoc($q7);
            $d8 = mysqli_fetch_assoc($q8);

            $data['summary'] = $d6 ? array_merge($d6, [
                'total_tagihan'    => $d7['total_tagihan'] ?? 0,
                'total_pemakaian'  => $d8['total_pemakaian'] ?? 0
            ]) : [
                'hari' => 0,
                'tgl_lengkap' => '0000-00-00',
                'waktu' => "00:00:00",
                'pemakaian' => 0,
                'tagihan' => 0,
                'status' => "BELUM ADA",
                'total_tagihan' => 0,
                'total_pemakaian' => 0
            ];
        }

        // Grafik Pemakaian (batang)
        $qPm = mysqli_query($koneksi, "SELECT MONTH(tgl) as bln, pemakaian FROM pemakaian WHERE username='$user' ORDER BY MONTH(tgl)");
        $pemakaianwarga = [];
        while ($d = mysqli_fetch_assoc($qPm)) {
            $pemakaianwarga[] = $air->bln($d['bln']);
            $pemakaianwarga[] = $d['pemakaianwarga'];
        }
        $data['pemakaianwarga'] = $pemakaianwarga;

        // Grafik Tagihan (garis)
        $qTg = mysqli_query($koneksi, "SELECT MONTH(tgl) as bln, tagihan FROM pemakaian WHERE username='$user' ORDER BY MONTH(tgl)");
        $tagihanwarga = [];
        while ($d = mysqli_fetch_assoc($qTg)) {
            $tagihanwarga[] = $air->bln($d['bln']);
            $tagihanwarga[] = $d['tagihanwarga'];
        }
        $qTgBlm = mysqli_query($koneksi, "SELECT SUM(tagihan) as blmlunas FROM pemakaian WHERE status='BELUM LUNAS' AND username='$user'");
        $dtg = mysqli_fetch_assoc($qTgBlm);

        $data['tagihanwarga'] = [
            'data' => $tagihan,
            'belum_lunas' => $dtg['blmlunas'] ?? 0
        ];
        $sql = mysqli_query($koneksi, "
            SELECT 
                SUM(CASE WHEN tipe = 'kos' THEN 1 ELSE 0 END) AS jumlah_kos,
                SUM(CASE WHEN tipe = 'RT' THEN 1 ELSE 0 END) AS jumlah_rt
            FROM user
        ");
        while ($d = mysqli_fetch_assoc($sql)) {
            $data[] = $d['jumlah_kos'];
            $data[] = $d['jumlah_rt'];
        }
        $sql = mysqli_query($koneksi, "
            SELECT MONTH(tgl) AS bln, SUM(pemakaian) AS pemakaian FROM pemakaian GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
        while ($d = mysqli_fetch_assoc($sql)) {
            $data[] = $air->bln($d['bln']);
            $data[] = $d['pemakaian'];
        }
        $sql = mysqli_query($koneksi, "
            SELECT MONTH(tgl) AS bln, SUM(tagihan) AS tagihan FROM pemakaian GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
        while ($d = mysqli_fetch_assoc($sql)) {
            $data[] = $air->bln($d['bln']);
            $data[] = $d['tagihan'];
        }
        $sql = mysqli_query($koneksi, "
            SELECT MONTH(tgl) AS bln, SUM(tagihan) AS tagihan FROM pemakaian WHERE status='LUNAS' GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
        while ($d = mysqli_fetch_assoc($sql)) {
            $data[] = $air->bln($d['bln']);
            $data[] = $d['tagihan'];
        }
        $sql = mysqli_query($koneksi, "
            SELECT MONTH(tgl) AS bln, COUNT(username) AS dicatat FROM pemakaian GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
        while ($d = mysqli_fetch_assoc($sql)) {
            $data[] = $air->bln($d['bln']);
            $data[] = $d['dicatat'];
        }
        $q1 = mysqli_query($koneksi, "SELECT COUNT(username) as jml_pelanggan FROM user WHERE level='warga'");
        $d1 = mysqli_fetch_assoc($q1);
        $sql = mysqli_query($koneksi, "
            SELECT MONTH(tgl) AS bln, COUNT(username) AS dicatat FROM pemakaian GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
        while ($d = mysqli_fetch_assoc($sql)) {
            $data[] = $air->bln($d['bln']);
            $data[] = $d1['jml_pelanggan'] - $d['dicatat'];
        }
        $sql = mysqli_query($koneksi, "
            SELECT MONTH(tgl) AS bln, COUNT(username) AS userlunas FROM pemakaian WHERE status='LUNAS' GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
        while ($d = mysqli_fetch_assoc($sql)) {
            $data[] = $air->bln($d['bln']);
            $data[] = $d['userlunas'];
        }
        $sql = mysqli_query($koneksi, "
            SELECT MONTH(tgl) AS bln, COUNT(username) AS userblm FROM pemakaian WHERE status='BELUM LUNAS' GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
        while ($d = mysqli_fetch_assoc($sql)) {
            $data[] = $air->bln($d['bln']);
            $data[] = $d['userblm'];
        }

        echo json_encode($data);
        exit;
    }

    
}
