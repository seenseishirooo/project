// elseif ($p == "pemakaianw") {
    //     $user = $_POST['y'];
    //     $response = [];
    //     $sql = mysqli_query($koneksi, "SELECT MONTH(tgl) as bln, pemakaian FROM pemakaian WHERE username='$user' ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $air->bln($d['bln']);
    //         $response[] = $d['pemakaian'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "tagihanw") {
    //     $user = $_POST['y'];
    //     // 1. Hitung total tagihan belum lunas
    //     $q1 = mysqli_query($koneksi, "SELECT SUM(tagihan) as blmlunas FROM pemakaian WHERE status='BELUM LUNAS' AND username='$user'");
    //     $d1 = mysqli_fetch_assoc($q1);
    //     $belumLunas = $d1['blmlunas'] ?? 0;

    //     // 2. Ambil data tagihan per bulan
    //     $data = [];
    //     $q2 = mysqli_query($koneksi, "SELECT MONTH(tgl) as bln, tagihan FROM pemakaian WHERE username='$user' ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($q2)) {
    //         $data[] = $air->bln($d['bln']);   // nama bulan
    //         $data[] = $d['tagihan'];          // nominal tagihan
    //     }

    //     // 3. Bungkus sebagai dua array terpisah
    //     $response = [
    //         'data' => $data,
    //         'belum_lunas' => $belumLunas
    //     ];

    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "pie") {
    //     $response = [];
    //     $sql = mysqli_query($koneksi, "
    //         SELECT 
    //             SUM(CASE WHEN tipe = 'kos' THEN 1 ELSE 0 END) AS jumlah_kos,
    //             SUM(CASE WHEN tipe = 'RT' THEN 1 ELSE 0 END) AS jumlah_rt
    //         FROM user
    //     ");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $d['jumlah_kos'];
    //         $response[] = $d['jumlah_rt'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "totalpm") {
    //     $response = [];
    //     $sql = mysqli_query($koneksi, "
    //         SELECT MONTH(tgl) AS bln, SUM(pemakaian) AS pemakaian FROM pemakaian GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $air->bln($d['bln']);
    //         $response[] = $d['pemakaian'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "totaltg") {
    //     $response = [];
    //     $sql = mysqli_query($koneksi, "
    //         SELECT MONTH(tgl) AS bln, SUM(tagihan) AS tagihan FROM pemakaian GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $air->bln($d['bln']);
    //         $response[] = $d['tagihan'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "totalpms") {
    //     $response = [];
    //     $sql = mysqli_query($koneksi, "
    //         SELECT MONTH(tgl) AS bln, SUM(tagihan) AS tagihan FROM pemakaian WHERE status='LUNAS' GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $air->bln($d['bln']);
    //         $response[] = $d['tagihan'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "sdhdicatat") {
    //     $response = [];
    //     $sql = mysqli_query($koneksi, "
    //         SELECT MONTH(tgl) AS bln, COUNT(username) AS dicatat FROM pemakaian GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $air->bln($d['bln']);
    //         $response[] = $d['dicatat'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "blmdicatat") {
    //     $response = [];
    //     $q1 = mysqli_query($koneksi, "SELECT COUNT(username) as jml_pelanggan FROM user WHERE level='warga'");
    //     $d1 = mysqli_fetch_assoc($q1);
    //     $sql = mysqli_query($koneksi, "
    //         SELECT MONTH(tgl) AS bln, COUNT(username) AS dicatat FROM pemakaian GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $air->bln($d['bln']);
    //         $response[] = $d1['jml_pelanggan'] - $d['dicatat'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "sdhlunas") {
    //     $response = [];
    //     $sql = mysqli_query($koneksi, "
    //         SELECT MONTH(tgl) AS bln, COUNT(username) AS userlunas FROM pemakaian WHERE status='LUNAS' GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $air->bln($d['bln']);
    //         $response[] = $d['userlunas'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }
    // elseif ($p == "blmlunas") {
    //     $response = [];
    //     $sql = mysqli_query($koneksi, "
    //         SELECT MONTH(tgl) AS bln, COUNT(username) AS userblm FROM pemakaian WHERE status='BELUM LUNAS' GROUP BY MONTH(tgl) ORDER BY MONTH(tgl) ASC");
    //     while ($d = mysqli_fetch_assoc($sql)) {
    //         $response[] = $air->bln($d['bln']);
    //         $response[] = $d['userblm'];
    //     }
    //     echo json_encode($response);
    //     exit;
    // }