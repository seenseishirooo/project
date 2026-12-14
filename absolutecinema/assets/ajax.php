<?php
// koneksi ke database MariaDB
session_start();
include '../assets/func.php';

$air = new klas_air;
$koneksi = $air->koneksi();

if (isset($_POST['p'])) {
    $p = $_POST['p'];

    if ($p == "dashboard") {
        $bln   = $_POST['t'];
        $level = $_POST['l'];
        $user  = $_POST['y'];

        $data = [
            "summary" => [],
            "grafik" => [],
            "pie" => [],
        ];

        // 🔹 Summary
        if (in_array($level, ['admin', 'bendahara', 'petugas'])) {
            $data["summary"] = array_merge(
                mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(username) as jml_pelanggan FROM user WHERE level='warga'")),
                mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(pemakaian) as jml_pemakaian FROM pemakaian WHERE tgl LIKE '$bln%'")),
                mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(username) as sdh_dicatat FROM pemakaian WHERE tgl LIKE '$bln%'")),
                mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(tagihan) as jml_tagihan FROM pemakaian WHERE tgl LIKE '$bln%' AND status = 'lunas'")),
                mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT 
                    SUM(status = 'LUNAS') as jml_lunas,
                    SUM(status != 'LUNAS') as jml_belum
                    FROM pemakaian WHERE tgl LIKE '$bln%'"))
            );
        } elseif ($level == "warga") {
            $q = mysqli_query($koneksi, "SELECT 
                DAY(tgl) as hari,
                DATE_FORMAT(tgl, '%d/%m/%Y') as tgl_lengkap,
                waktu, pemakaian, tagihan, status
                FROM pemakaian 
                WHERE username = '$user' AND tgl LIKE '$bln%' 
                ORDER BY tgl DESC, waktu DESC 
                LIMIT 1");
            $d = mysqli_fetch_assoc($q);

            $tagihan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(tagihan) as total_tagihan FROM pemakaian WHERE status='BLM LUNAS' AND username='$user'"));
            $pemakaian = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(pemakaian) as total_pemakaian FROM pemakaian WHERE username='$user'"));
            // Cek status global
            $qStatus = mysqli_query($koneksi, "SELECT COUNT(*) as blm_lunas FROM pemakaian WHERE status='BLM LUNAS' AND username='$user'");
            $dStatus = mysqli_fetch_assoc($qStatus);
            // Set status global
            $status_global = ($dStatus['blm_lunas'] > 0) ? 'BELUM LUNAS' : 'LUNAS';

            $data["summary"] = $d ? array_merge($d, [
                "total_tagihan" => $tagihan['total_tagihan'] ?? 0,
                "total_pemakaian" => $pemakaian['total_pemakaian'] ?? 0,
                "status_global" => $status_global
            ]) : [
                "hari" => 0,
                "tgl_lengkap" => "0000-00-00",
                "waktu" => "00:00:00",
                "pemakaian" => 0,
                "tagihan" => 0,
                "status" => "BELUM ADA",
                "total_tagihan" => 0,
                "total_pemakaian" => 0
            ];
        }

        // 🔹 Fungsi pembantu grafik
        function ambilGrafik($koneksi, $sql, $label = null, $isBulan = true) {
            global $air;
            $arr = [];
            $q = mysqli_query($koneksi, $sql);
            while ($d = mysqli_fetch_assoc($q)) {
                $arr[] = $isBulan ? $air->bln($d['bln']) : $d['bln'];
                $arr[] = $d['val'];
            }
            return $arr;
        }

        // 🔹 Grafik Pemakaian dan Tagihan Warga
        $data["grafik"]["pemakaianwarga"] = ambilGrafik($koneksi, "SELECT MONTH(tgl) as bln, pemakaian as val FROM pemakaian WHERE username='$user' ORDER BY bln ASC");
        $data["grafik"]["tagihanwarga"]   = ambilGrafik($koneksi, "SELECT MONTH(tgl) as bln, tagihan as val FROM pemakaian WHERE username='$user' ORDER BY bln ASC");
        $qTgLns = mysqli_query($koneksi, "SELECT SUM(tagihan) as lunas FROM pemakaian WHERE status='LUNAS' AND username='$user'");
        $data["grafik"]["lunas"] = mysqli_fetch_assoc($qTgLns)['lunas'] ?? 0;
        $qTgBlm = mysqli_query($koneksi, "SELECT SUM(tagihan) as blmlunas FROM pemakaian WHERE status='BLM LUNAS' AND username='$user'");
        $data["grafik"]["belum_lunas"] = mysqli_fetch_assoc($qTgBlm)['blmlunas'] ?? 0;

        // 🔹 Grafik Total & Status (ORDER BY ditambahkan agar bulan urut)
        $grafikSQL = [
            "pemakaian_total" => "SELECT MONTH(tgl) as bln, SUM(pemakaian) as val FROM pemakaian GROUP BY bln ORDER BY bln ASC",
            "tagihan_total" => "SELECT MONTH(tgl) as bln, SUM(tagihan) as val FROM pemakaian GROUP BY bln ORDER BY bln ASC",
            "tagihan_lunas" => "SELECT MONTH(tgl) as bln, SUM(tagihan) as val FROM pemakaian WHERE status='LUNAS' GROUP BY bln ORDER BY bln ASC",
            "sdh_dicatat" => "SELECT MONTH(tgl) as bln, COUNT(username) as val FROM pemakaian GROUP BY bln ORDER BY bln ASC",
            "sdh_lunas" => "SELECT MONTH(tgl) as bln, COUNT(username) as val FROM pemakaian WHERE status='LUNAS' GROUP BY bln ORDER BY bln ASC",
            "blm_lunas" => "SELECT MONTH(tgl) as bln, COUNT(username) as val FROM pemakaian WHERE status='BLM LUNAS' GROUP BY bln ORDER BY bln ASC",
        ];

        foreach ($grafikSQL as $key => $sql) {
            $data["grafik"][$key] = ambilGrafik($koneksi, $sql);
        }

        // 🔹 Blm dicatat (manual karena perlu total pelanggan)
        $qjml = mysqli_query($koneksi, "SELECT COUNT(username) as jml FROM user WHERE level='warga'");
        $total = mysqli_fetch_assoc($qjml)['jml'];
        $q = mysqli_query($koneksi, "SELECT MONTH(tgl) as bln, COUNT(username) as val FROM pemakaian GROUP BY bln ORDER BY bln ASC");
        while ($d = mysqli_fetch_assoc($q)) {
            $data["grafik"]["blm_dicatat"][] = $air->bln($d['bln']);
            $data["grafik"]["blm_dicatat"][] = $total - $d['val'];
        }

        // 🔹 Pie
        $q = mysqli_query($koneksi, "SELECT 
            SUM(CASE WHEN tipe = 'kost' THEN 1 ELSE 0 END) AS jumlah_kos,
            SUM(CASE WHEN tipe = 'RT' THEN 1 ELSE 0 END) AS jumlah_rt FROM user");
        $d = mysqli_fetch_assoc($q);
        $data["pie"] = [
            "jumlah_kos" => $d["jumlah_kos"],
            "jumlah_rt" => $d["jumlah_rt"]
        ];

        header("Content-Type: application/json");
        echo json_encode($data);
        exit;
    }
}
?>
