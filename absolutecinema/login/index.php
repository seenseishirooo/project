<?php
session_start();
if (empty($_SESSION['user']) && empty($_SESSION['pass'])){
    echo "<script>window.location.replace('../index.php')</script>";
}
include '../assets/func.php';
$air = new klas_air;
$koneksi = $air->koneksi();
$dt_user=$air->dt_user($_SESSION['user']);
$level=$dt_user[2];
$lvl_log2=$dt_user[2];

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Manajemen Air</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="../css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script>
            const user = <?= json_encode($_SESSION['user'] ?? ''); ?>;
            const userLevel = <?= json_encode($lvl_log2 ?? ''); ?>;
        </script>
        <script src="../js/air.js"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">Manajemen Air</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#!">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt fa-fade text-primary"></i></div>
                                Dashboard
                            </a>
                            
                            <?php
                            if ($level == "admin") {
                                ?>
                                <a class="nav-link <?= (isset($_GET['p']) && $_GET['p'] == 'user') ? 'active' : '' ?>" href="index.php?p=user">
                                    <div class="sb-nav-link-icon">
                                    <i class="fas fa-users text-primary fa-fade me-2"></i>
                                    </div>
                                    Manajemen User
                                </a>
                                <a class="nav-link <?= (isset($_GET['p']) && $_GET['p'] == 'tarif') ? 'active' : '' ?>" href="index.php?p=tarif">
                                    <div class="sb-nav-link-icon">
                                    <i class="fas fa-money-bill-transfer text-primary fa-fade me-2"></i>
                                    </div>
                                    Manajemen Tarif
                                </a>
                                <a class="nav-link" href="index.php?p=catat_meter">
                                    <div class="sb-nav-link-icon">
                                        <i class="fa-solid fa-chart-simple fa-fade text-primary"></i>
                                    </div>
                                    Lihat Pemakaian Warga
                                </a>
                                <!-- <a class="nav-link" href="index.php?p=pembayaran_warga">
                                    <div class="sb-nav-link-icon">
                                        <i class="fas fa-money-bill-wave fa-fade text-primary"></i>
                                    </div>
                                    Pembayaran Warga
                                </a> -->
                                
                            <?php
                            } elseif ($level == "bendahara") {
                            ?>
                                <a class="nav-link <?= (isset($_GET['p']) && $_GET['p'] == 'tarif') ? 'active' : '' ?>" href="index.php?p=tarif">
                                    <div class="sb-nav-link-icon">
                                    <i class="fas fa-money-bill-transfer text-primary fa-fade me-2"></i>
                                    </div>
                                    Manajemen Tarif
                                </a>
                                <!-- <a class="nav-link" href="index.php?p=pembayaran_warga">
                                    <div class="sb-nav-link-icon">
                                        <i class="fas fa-money-bill-wave fa-fade text-primary"></i>
                                    </div>
                                    Pembayaran Warga
                                </a> -->
                                <a class="nav-link" href="index.php?p=catat_meter">
                                    <div class="sb-nav-link-icon">
                                        <i class="fa-solid fa-chart-simple fa-fade text-primary"></i>
                                    </div>
                                    Lihat Pemakaian Warga
                                </a>
                                
                            <?php
                            } elseif ($level == "warga"){
                                ?>
                                <a class="nav-link" href="index.php?p=pemakaian">
                                    <div class="sb-nav-link-icon">
                                        <i class="fa-solid fa-chart-simple fa-fade text-primary fa-fade"></i>
                                    </div>
                                    Lihat Pemakaian
                                </a>
                                <!-- <a class="nav-link" href="index.php?p=tagihan">
                                    <div class="sb-nav-link-icon">
                                        <i class="fa-solid fa-file-invoice-dollar fa-fade text-primary"></i>
                                    </div>
                                    Lihat Tagihan
                                </a> -->
                                <!-- <a class="nav-link" href="index.php?p=pembayaran_tagihan">
                                    <div class="sb-nav-link-icon">
                                        <i class="fas fa-money-bill-wave fa-fade text-primary"></i>
                                    </div>
                                    Pembayaran Tagihan
                                </a> -->
                            <?php
                            } elseif ($level == "petugas") {
                                ?>
                                <a class="nav-link <?= (isset($_GET['p']) && $_GET['p'] == 'catat_meter') ? 'active' : '' ?>" href="index.php?p=catat_meter">
                                    <div class="sb-nav-link-icon">
                                        <i class="fa-solid fa-pen fa-fade text-primary"></i>
                                    </div>
                                    Catat Data Meter Warga
                                </a>
                            <?php
                            }
                            ?>
                            

                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small"><i class="fa-solid fa-user fa-flip text-danger"></i> Logged in as: <?php echo $dt_user[2]?></div>
                        <?php
                        echo $dt_user[0].' ('.$dt_user[1].')';
                        ?>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <?php
                        // echo $_SERVER['REQUEST_URI'];
                        $e=explode("=",$_SERVER['REQUEST_URI']);
                        // echo "<BR>[0]: $e[0] --> [1] $e[1]";
                        if (!empty($e[1])) {
                            if ($e[1] == "user" || $e[1] == "user_edit&user") {
                                $h1 = "Manajemen User";
                                $li = "Menu untuk CRUD User";
                            } elseif ($e[1] == "pemakaian_warga") {
                                $h1 = "Lihat Pemakaian Warga";
                                $li = "Lihat Data Pemakaian Air Warga";
                            } elseif ($e[1] == "pembayaran_warga") {
                                $h1 = "Lihat Pembayaran Warga";
                                $li = "Lihat Data Pembayaran Air Warga";
                            }
                            elseif ($e[1] == "ubah_data_meter_warga") {
                                $h1 = "Ubah Data Meter Warga";
                                $li = "Ubah Data Meter Air Warga";
                            }
                            elseif ($e[1] == "ubah_data_meter_1_bulan") {
                                $h1 = "Ubah Data Meter Warga 1 Bulan";
                                $li = "Ubah Data Meter Air Warga Selama 1 Bulan";
                            }
                            elseif ($e[1] == "catat_meter" || $e[1] == "catat_meter_edit&no") {
                                $h1 = "Catat Data Meter Warga";
                                $li = "Catat Data Meter Air Warga";
                                if ($lvl_log2 == "admin" || $lvl_log2 == "bendahara"){
                                $h1 = "Lihat Pemakaian Warga";
                                $li = "Lihat Data Pemakaian Air Warga";
                                }
                            }
                            elseif ($e[1] == "pemakaian") {
                                $h1 = "Pemakaian & Tagihan Air";
                                $li = "Data Pemakaian & Tagihan Air";
                            }
                            // elseif ($e[1] == "tagihan") {
                            //     $h1 = "Melihat Tagihan";
                            //     $li = "Melihat Tagihan Air";
                            // }
                            elseif ($e[1] == "pembayaran_tagihan") {
                                $h1 = "Pembayaran Tagihan";
                                $li = "Pembayaran Tagihan Air";
                            } elseif ($e[1] == "tarif" || $e[1] == "tarif_edit&kd_tarif") {
                                $h1 = "Manajemen Tarif";
                                $li = "Menu untuk CRUD Tarif";
                            }
                        }else {
                            $h1 = "Dashboard";
                            $li = "Dashboard";
                        }                        
                        ?>
                        <h1 class="mt-4"><?php echo $h1?></h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active"><?php echo $li?></li>
                        </ol>
                        <?php
                        // echo "sesi user: " . $_SESSION['user'] ."sesi pass: " . $_SESSION['pass'];
                        // session_destroy();
                        // echo "<BR> setelah session destroy sesi user: " . $_SESSION['user'] ."sesi pass: " . $_SESSION['pass'];
                        ?>
                        <div class="row mb-3" id="pilih_waktu">
                            <div class="col-xl-3 col-md-12">
                                <label for="sel1" class="form-label">Pilih Waktu:</label>
                                <select class="form-select" id="sel1" name="pilih_waktu">
                                    <option value="">-- Pilih Bulan --</option>
                                    <?php
                                    for ($i = 1; $i <= 12; $i++) {
                                        if ($i < 10) $i = '0' . $i;
                                        echo "<option value=" . date("Y") . "-" . $i . ">".$air->bln($i)." - ". date("Y")."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                    <div class="row" id="summary">
                        <?php if ($lvl_log2 == "warga") : ?>
                            <!-- Kartu 1: Waktu Pencatatan -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body d-flex justify-content-center">
                                        <h1></h1>
                                        <div class="ms-3"></div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-center">
                                        <div class="small text-white" id="smtxt">Waktu Pencatatan</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 2: Pemakaian Air -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body d-flex justify-content-center">
                                        <h1></h1>
                                        <div class="ms-3">m<sup>3</sup></div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-center">
                                        <div class="small text-white">Pemakaian Air</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 3: Tagihan -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body d-flex justify-content-center">
                                        <h1></h1>
                                        <div class="ms-3">Rp</div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-center">
                                        <div class="small text-white">Tagihan</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 4: Status Tagihan -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body d-flex justify-content-center">
                                        <h1></h1>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-center">
                                        <div class="small text-white">Status Tagihan</div>
                                    </div>
                                </div>
                            </div>

                        <?php else : ?>
                            <!-- Untuk bendahara dan level lainnya -->
                            <!-- Kartu 1: Pelanggan -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body d-flex justify-content-center">
                                        <h1></h1>
                                        <div class="ms-3">orang</div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-center">
                                        <div class="small text-white">Pelanggan</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 2: Tagihan / Pemakaian Air -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body d-flex justify-content-center">
                                        <h1></h1>
                                        <div class="ms-3">
                                            <?php echo ($lvl_log2 == "bendahara") ? 'Rp' : 'm<sup>3</sup>'; ?>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-center">
                                        <div class="small text-white">
                                            <?php echo ($lvl_log2 == "bendahara") ? 'Pemasukan' : 'Pemakaian Air'; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 3: Sudah Bayar / Sudah Dicatat -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body d-flex justify-content-center">
                                        <h1></h1>
                                        <div class="ms-3">
                                            <?php echo ($lvl_log2 == "bendahara") ? 'warga' : 'warga'; ?>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-center">
                                        <div class="small text-white">
                                            <?php echo ($lvl_log2 == "bendahara") ? 'Sudah Lunas' : 'Sudah Dicatat'; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu 4: Belum Bayar / Belum Dicatat -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body d-flex justify-content-center">
                                        <h1></h1>
                                        <div class="ms-3">
                                            <?php echo ($lvl_log2 == "bendahara") ? 'warga' : 'warga'; ?>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-center">
                                        <div class="small text-white">
                                            <?php echo ($lvl_log2 == "bendahara") ? 'Belum Bayar' : 'Belum Dicatat'; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                        <div class="row" id="grafik">
                            <div class="col-xl-6" id="pemakaianw">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        Total Pemakaian Air (m<sup>3</sup>)
                                        <span id="subtotalpmw" class="ms-2 text-primary fw-bold"></span>
                                    </div>
                                    <div class="card-body"><canvas id="batangw" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="totalpm">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-area me-1"></i>
                                        Total Pemakaian Air (m<sup>3</sup>)
                                        <span id="subtotalpm" class="ms-2 text-primary fw-bold"></span>
                                    </div>
                                    <div class="card-body"><canvas id="garistotalpm" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="pie">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        Grafik Tipe Pelanggan
                                    </div>
                                    <div class="card-body"><canvas id="chartPie" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="totaltg">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-area me-1"></i>
                                        Total Tagihan Air (Rp)
                                        <span id="subtotaltg" class="ms-2 text-primary fw-bold"></span>
                                    </div>
                                    <div class="card-body"><canvas id="garistotaltg" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="totalpms">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-area me-1"></i>
                                        Total Pemasukan Air (Rp)
                                        <span id="subtotalpms" class="ms-2 text-primary fw-bold"></span>
                                    </div>
                                    <div class="card-body"><canvas id="garistotalpms" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="sdhdicatat">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        Grafik Jumlah Warga Sudah Dicatat
                                    </div>
                                    <div class="card-body"><canvas id="batangsdhdicatat" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="blmdicatat">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <span class="text-danger">
                                            <i class="fas fa-chart-bar me-1"></i> Grafik Jumlah Warga Belum Dicatat
                                        </span>
                                    </div>
                                    <div class="card-body"><canvas id="batangblmdicatat" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="sdhlunas">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        Grafik Jumlah Warga Sudah Lunas
                                    </div>
                                    <div class="card-body"><canvas id="batangsdhlunas" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="blmlunas">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <span class="text-danger">
                                            <i class="fas fa-chart-bar me-1"></i> Grafik Jumlah Warga Belum Lunas
                                        </span>
                                    </div>
                                    <div class="card-body"><canvas id="batangblmlunas" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6" id="tagihanw">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-area me-1"></i>
                                        Total Pembayaran air (Rp)
                                        <span id="subtotaltgw" class="ms-2 text-primary fw-bold"></span>
                                        <span id="blm_lunas" class="ms-2 text-danger fw-bold"></span>
                                    </div>
                                    <div class="card-body"><canvas id="garisw" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                        </div>
                        <?php
                        if (isset($_POST['tombol'])){
                            $t=$_POST['tombol'];
                            if ($t=="user_add"){
                                $user=$_POST['user'];
                                $pass=password_hash($_POST['pwd'],PASSWORD_DEFAULT);
                                $pass2=$_POST['pwd'];
                                $nama=$_POST['nama'];
                                $alamat=$_POST['alamat'];
                                $kota=$_POST['kota'];
                                $level=$_POST['level'];
                                $tipe=$_POST['tipe'];
                                $status=$_POST['status'];
                                $tlp=$_POST['tlp'];

                                $qc=mysqli_query($koneksi, "SELECT username FROM user WHERE username='$user'");
                                $qj=mysqli_num_rows($qc);
                                //jika tidak ada
                                if (empty($qj)){
                                    mysqli_query($koneksi,"INSERT INTO user(username,password,nama,alamat,kota,level,tipe,status,tlp) VALUES('$user','$pass',\"$nama\",'$alamat','$kota','$level','$tipe','$status','$tlp')");
                                    if (mysqli_affected_rows($koneksi)>0){
                                        echo "<div class='alert alert-success alert-dismissible fade show id=alert-user'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Data</strong> Berhasil Masuk
                                            </div>";
                                    }
                                    else {
                                        echo "<div class='alert alert-danger alert-dismissible fade show id=alert-user'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Data</strong> Gagal Masuk
                                            </div>";
                                    }
                                }
                                else{ //username ganda
                                    echo "<div class='alert id=alert-user alert-danger alert-dismissible fade show'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Username $user</strong> Sudah ada
                                            </div>";
                                }
                            } elseif ($t=="tarif_add"){
                                $kd_tarif=$_POST['kd_tarif'];
                                // $tarif=$_POST['tarif'];
                                $tarif=isset($_POST['tarif']) ? $_POST['tarif'] :'';
                                $tipe=$_POST['tipe'];
                                $status = isset($_POST['status']) ? $_POST['status'] : 'TDK AKTIF';

                                $qc=mysqli_query($koneksi, "SELECT kd_tarif FROM tarif WHERE kd_tarif='$kd_tarif'");
                                $qj=mysqli_num_rows($qc);
                                //jika tidak ada
                                $tarif = isset($_POST['tarif']) && is_numeric($_POST['tarif']) ? (int)$_POST['tarif'] : null;

                                if ($tarif === null) {
                                    echo "<div id='alert-tarif2' class='alert alert-danger alert-dismissible fade show'>
                                            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                                            <strong>Data</strong> Gagal Masuk: Tarif tidak valid
                                        </div>";
                                    return;
                                }if (empty($qj)){
                                    mysqli_query($koneksi,"INSERT INTO tarif(kd_tarif,tarif,tipe,status) VALUES('$kd_tarif','$tarif',\"$tipe\",'$status')");
                                    if (mysqli_affected_rows($koneksi)>0){
                                        echo "<div class='alert alert-success alert-dismissible fade show id=alert-tarif'>
                                                <button type=button class=btn-close data-bs-dismiss=alert ></button>
                                                <strong>Data</strong> Berhasil Masuk
                                            </div>";
                                    }
                                    else {
                                        echo "<div class='alert alert-danger alert-dismissible fade show id=alert-tarif'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Data</strong> Gagal Masuk
                                            </div>";
                                    }
                                }
                                else{ //tarif ganda
                                    echo "<div class='alert alert-danger alert-dismissible fade show'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Kode Tarif $kd_tarif</strong> Sudah ada
                                            </div>";
                                }
                            }
                            elseif ($t=="catat_meter_add"){
                                $username=$_POST['username'];
                                $meter_awal=$_POST['meter_awal'];
                                $meter_akhir=$_POST['meter_akhir'];
                                $kd_tarif=$air->user_to_idtarif($username);
                                $tarif=$air->kdtarif_to_tarif($kd_tarif);
                                $status=(isset($_POST['status']))? $_POST['status']:'BLM LUNAS';
                                
                                
                                // $qc=mysqli_query($koneksi, "SELECT kd_tarif FROM tarif WHERE kd_tarif='$kd_tarif'");
                                // $qj=mysqli_num_rows($qc);
                                $pemakaian = $meter_akhir - $meter_awal;
                                $tagihan=$tarif * $pemakaian;
                                if ($pemakaian < 0) {
                                    echo "<div id='alert-meter' class='alert alert-danger alert-dismissible fade show'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Meter Akhir  Harus Lebih Besar dari </strong>Meter Awal
                                            </div>";
                                } else {
                                    mysqli_query($koneksi, "INSERT INTO pemakaian (username,meter_awal,meter_akhir,pemakaian,tgl,waktu,kd_tarif,tagihan,status) VALUES ('$username','$meter_awal','$meter_akhir','$pemakaian',CURRENT_DATE,CURRENT_TIME,'$kd_tarif','$tagihan','$status') ");
                                    if (mysqli_affected_rows($koneksi)>0){
                                        echo "<div class='alert alert-success alert-dismissible fade show id=alert-meter'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Data</strong> Berhasil Masuk
                                            </div>";
                                    }
                                    else {
                                        echo "<div class='alert alert-danger alert-dismissible fade show id=alert-meter'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Data</strong> Gagal Masuk
                                            </div>";
                                    }
                                }
                                
                            } elseif ($t=="tarif_edit") {
                                $kd_tarif=$_POST['kd_tarif'];
                                $tarif=$_POST['tarif'];
                                $tipe=$_POST['tipe'];
                                $status=$_POST['status'];

                                $qcp=mysqli_query($koneksi, "SELECT kd_tarif FROM tarif WHERE kd_tarif='$kd_tarif'");
                                $dcp=mysqli_fetch_row($qcp);

                                mysqli_query($koneksi,"UPDATE tarif SET tarif='$tarif',tipe=\"$tipe\",status='$status' WHERE kd_tarif='$kd_tarif'");
                                if (mysqli_affected_rows($koneksi)>0){
                                    echo "<div id=alert-tarif class='alert alert-success alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Berhasil di Update
                                        </div>";
                                }
                                else {
                                    echo "<div id=alert-tarif class='alert alert-primary alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Tidak ada Perubahan
                                        </div>";
                                }
                            } elseif ($t=="catat_meter_edit") {
                                $no = $_POST['no'];
                                $meter_awal = $_POST['meter_awal'];
                                $meter_akhir = $_POST['meter_akhir'];
                                $status=(isset($_POST['status']))? $_POST['status']:'BLM LUNAS';

                                $username = $air->no_to_user($no);
                                $kd_tarif = $air->user_to_idtarif($username);
                                $tarif = $air->kdtarif_to_tarif($kd_tarif);

                                $pemakaian = $meter_akhir - $meter_awal;
                                $tagihan = $tarif * $pemakaian;

                                // $qcp=mysqli_query($koneksi, "SELECT username FROM pemakaian WHERE username='$username'");
                                // $dcp=mysqli_fetch_row($qcp);

                                if ($pemakaian < 0) {
                                    echo "<div class='alert alert-danger alert-dismissible fade show'>
                                                <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                <strong>Meter Akhir  Harus Lebih Besar dari </strong>Meter Awal
                                            </div>";
                                } else {
                                    if ($lvl_log2 == "admin" || $lvl_log2 == "bendahara") {
                                        mysqli_query($koneksi,"UPDATE pemakaian SET meter_awal='$meter_awal',meter_akhir='$meter_akhir',pemakaian='$pemakaian',tagihan='$tagihan',status='$status' WHERE no='$no'");
                                        if (mysqli_affected_rows($koneksi) > 0) {
                                            echo "<div id='alert-meter' class='alert alert-success alert-dismissible fade show'>
                                                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                                                    <strong>Data</strong> Berhasil di Update
                                                </div>";
                                        } else {
                                            echo "<div id='alert-meter' class='alert alert-primary alert-dismissible fade show'>
                                                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                                                    <strong>Data</strong> Tidak ada Perubahan
                                                </div>";
                                        }

                                    } else {
                                        $q = mysqli_query($koneksi, "SELECT meter_awal, meter_akhir FROM pemakaian WHERE no='$no'");
                                        $d = mysqli_fetch_assoc($q);

                                        if ($d) {
                                            if ($d['meter_awal'] == $meter_awal && $d['meter_akhir'] == $meter_akhir) {
                                                // Tidak ada perubahan
                                                echo "<div id='alert-meter' class='alert alert-primary alert-dismissible fade show'>
                                                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                                                        <strong>Data</strong> Tidak ada Perubahan
                                                    </div>";
                                            } else {
                                                // Ada perubahan → jalankan update
                                                mysqli_query($koneksi, "UPDATE pemakaian SET
                                                    meter_awal='$meter_awal',
                                                    meter_akhir='$meter_akhir',
                                                    pemakaian='$pemakaian',
                                                    tgl=CURRENT_DATE(),
                                                    waktu=CURRENT_TIME(),
                                                    tagihan='$tagihan',
                                                    status='$status'
                                                    WHERE no='$no'");

                                                if (mysqli_affected_rows($koneksi) > 0) {
                                                    echo "<div id='alert-meter' class='alert alert-success alert-dismissible fade show'>
                                                            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                                                            <strong>Data</strong> Berhasil di Update
                                                        </div>";
                                                } else {
                                                    echo "<div id='alert-meter' class='alert alert-danger alert-dismissible fade show'>
                                                            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                                                            <strong>Error:</strong> Gagal update data.
                                                        </div>";
                                                }
                                            }
                                        } else {
                                            echo "<div class='alert alert-warning'>Data dengan nomor <strong>$no</strong> tidak ditemukan.</div>";
                                        }

                                    }
                                }
                            } elseif ($t=="catat_meter_hapus") {
                                $no=$_POST['no'];
                                mysqli_query($koneksi,"DELETE FROM pemakaian WHERE no='$no'");
                                if (mysqli_affected_rows($koneksi)>0){
                                    echo "<div id=alert-meter class='alert alert-success alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Berhasil di Hapus
                                        </div>";
                                }
                                else {
                                    echo "<div id=alert-meter class='alert alert-danger alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Gagal di Hapus
                                        </div>";
                                }
                            } elseif ($t=="tarif_hapus") {
                                $kd_tarif=$_POST['kd_tarif'];
                                mysqli_query($koneksi,"DELETE FROM tarif WHERE kd_tarif='$kd_tarif'");
                                if (mysqli_affected_rows($koneksi)>0){
                                    echo "<div id=alert-tarif class='alert alert-success alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Berhasil di Hapus
                                        </div>";
                                }
                                else {
                                    echo "<div id=alert-tarif class='alert alert-danger alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Gagal di Hapus
                                        </div>";
                                }
                            } elseif ($t=="user_edit") {
                                $user=$_POST['user'];
                                $pass=$_POST['pwd'];
                                // $pass2=$_POST['pwd'];
                                $nama=$_POST['nama'];
                                $alamat=$_POST['alamat'];
                                $kota=$_POST['kota'];
                                $level=$_POST['level'];
                                $tipe=$_POST['tipe'];
                                $status=$_POST['status'];
                                $tlp=$_POST['tlp'];

                                $qcp=mysqli_query($koneksi, "SELECT password FROM user WHERE username='$user'");
                                $dcp=mysqli_fetch_row($qcp);
                                $pass_db=$dcp[0];

                                if ($pass==$pass_db){
                                    //tdk ada perubahan
                                    mysqli_query($koneksi,"UPDATE user SET nama=\"$nama\",alamat='$alamat',kota='$kota',level='$level',tipe='$tipe',status='$status',tlp='$tlp' WHERE username='$user'");
                                } else {
                                    //ada perubahan
                                    $pass2=password_hash($pass,PASSWORD_DEFAULT);
                                    mysqli_query($koneksi,"UPDATE user SET password='$pass2',nama=\"$nama\",alamat='$alamat',kota='$kota',level='$level',tipe='$tipe',status='$status',tlp='$tlp' WHERE username='$user'");
                                }

                                
                                if (mysqli_affected_rows($koneksi)>0){
                                    echo "<div id=alert-user class='alert alert-success alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Berhasil di Update
                                        </div>";
                                }
                                else {
                                    echo "<div id=alert-user class='alert alert-primary alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Tidak ada Perubahan
                                        </div>";
                                }
                            } elseif ($t=="user_hapus") {
                                $user=$_POST['user'];
                                mysqli_query($koneksi,"DELETE FROM user WHERE username='$user'");
                                if (mysqli_affected_rows($koneksi)>0){
                                    echo "<div id=alert-user class='alert alert-success alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Berhasil di Hapus
                                        </div>";
                                }
                                else {
                                    echo "<div id=alert-user class='alert alert-danger alert-dismissible fade show'>
                                            <button type=button class=btn-close data-bs-dismiss=alert></button>
                                            <strong>Data</strong> Gagal di Hapus
                                        </div>";
                                }
                            }
                        } elseif (isset($_GET['p'])){
                            $p=$_GET['p'];
                            if($p=="user_edit"){
                                $user = $_GET['user'];
                                $q=mysqli_query($koneksi, "SELECT password,nama,alamat,kota,level,tipe,status,tlp FROM user WHERE username='$user'");
                                $d=mysqli_fetch_row($q);
                                $pass = $d[0];
                                $pass2 = password_hash($pass, PASSWORD_DEFAULT);
                                $nama = $d[1];
                                $alamat = $d[2];
                                $kota = $d[3]; // Assuming this is the 'Kata' field
                                $level = $d[4];
                                $tipe = $d[5];
                                $status = $d[6];
                                $tlp = $d[7];
                            } elseif ($p=="catat_meter_edit"){
                                // echo "halo rek";
                                $no = $_GET['no'];
                                $q=mysqli_query($koneksi, "SELECT username,meter_awal,meter_akhir,status FROM pemakaian WHERE no='$no'");
                                $d=mysqli_fetch_row($q);
                                $username = $d[0];
                                $meter_awal = $d[1];
                                $meter_akhir = $d[2];
                                $status= $d[3];
                            } elseif ($p =='catat_meter') {
                                $status="";
                                $meter_awal="";
                                $meter_akhir="";
                            } elseif ($p =='catat_meter') {
                                $status="";
                            } elseif ($p =='tarif') {
                                $status="";
                            } elseif ($p =='tarif') {
                                $kd_tarif="";
                                $status="";
                                $tarif="";
                                $tipe="";
                            } elseif (isset($_GET['p'])){
                                $p=$_GET['p'];
                                if($p=="tarif_edit"){
                                    // echo "halo rek";
                                    $kd_tarif = $_GET['kd_tarif'];
                                    $q=mysqli_query($koneksi, "SELECT kd_tarif,tarif,tipe,status FROM tarif WHERE kd_tarif='$kd_tarif'");
                                    $d=mysqli_fetch_row($q);
                                    $tarif = $d[1];
                                    $tipe = $d[2];
                                    $status = $d[3];
                                } elseif ($p =='tarif') {
                                    $kd_tarif="";
                                    $status="";
                                }
                            }
                        } 
                        ?>
                        <div class="card mb-4" id="user_add">
                            <div class="card-header">
                                <i class="fas fa-user-plus text-primary fa-fade me-2"></i>
                                User
                            </div>
                            <div class="card-body">
                                <form method="post" class="needs-validation" id="user_form">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username:</label>
                                        <input type="text" class="form-control" id="username" placeholder="Enter Username" name="user" value="<?php echo $user ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="pwd" class="form-label">Password:</label>
                                        <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pwd" value="<?php echo $pass ?>" required>
                                    </div>
                                    <div class="mb-3 ">
                                        <label for="nama" class="form-label">Nama:</label>
                                        <input type="text" class="form-control" id="nama" placeholder="Enter Nama" name="nama" value="<?php echo $nama ?>" required>
                                    </div>
                                    <div class="mb-3 ">
                                        <label for="alamat">Alamat:</label>
                                        <textarea class="form-control" rows="5" id="alamat" name="alamat"><?php echo $alamat ?></textarea>
                                    </div>
                                    <div class="mb-3 ">
                                        <label for="kota" class="form-label">Kota:</label>
                                        <input type="text" class="form-control" id="KOTA" placeholder="Enter Kota" name="kota" value="<?php echo $kota ?>">
                                    </div>
                                    <div class="mb-3 ">
                                        <label for="tlp" class="form-label">Telepon:</label>
                                        <input type="text" class="form-control" id="tlp" placeholder="Enter Telepon" name="tlp" value="<?php echo $tlp ?>">
                                    </div>
                                    <div class="mb-3 ">
                                        <label for="level" class="form-label">Level:</label>
                                        <select class="form-select" name="level">
                                            <option value="">Level</option>
                                            <?php
                                            $lv=array("admin","bendahara","petugas","warga");
                                            foreach($lv as $lv2){
                                                if ($level == $lv2) $sel="SELECTED";
                                                else $sel="";
                                                echo "<option value=$lv2 $sel>".ucwords($lv2)."</option>";
                                            }
                                            ?> 
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tipe" class="form-label">Tipe:</label>
                                        <select class="form-select" name="tipe">
                                            <option value="">Tipe</option>
                                            <?php
                                            $tp=array("RT","kost");
                                            foreach($tp as $tp2){
                                                if ($tipe == $tp2) $sel="SELECTED";
                                                else $sel="";
                                                echo "<option value=$tp2 $sel>".ucwords($tp2)."</option>";
                                            }
                                            ?>   
                                        </select>
                                    </div>
                                    <div class="mb-3 ">
                                        <label for="status" class="form-label">Status:</label>
                                        <select class="form-select" name="status">
                                            <option value="">Status</option>
                                            <?php
                                            $st=array("AKTIF","TIDAK AKTIF");
                                            foreach($st as $st2){
                                                if ($status == $st2) $sel="SELECTED";
                                                else $sel="";
                                                echo "<option value='$st2' $sel>$st2</option>";
                                            }
                                            ?>   
                                        </select>
                                    </div>
                                    <button type="simpan" class="btn btn-primary" name="tombol" value="user_add">Simpan</button>
                                </form>
                            </div>
                        </div>
                        <div class="card mb-4" id="tarif_add">
                            <div class="card-header">
                                <i class="fas fa-money-bill-transfer text-primary fa-fade me-2"></i>
                                Tarif
                            </div>
                            <div class="card-body">
                                <form method="post" class="needs-validation" id="tarif_form">
                                    <div class="mb-3">
                                        <label for="kd_tarif" class="form-label">Kode Tarif:</label>
                                        <input type="text" class="form-control" id="kd_tarif" placeholder="Enter Kode Tarif" name="kd_tarif" value="<?php echo $kd_tarif ?>" required>
                                    </div>
                                    <!-- <div class="mb-3">
                                        <label for="pwd" class="form-label">Password:</label>
                                        <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pwd" value="<?php //echo $pass ?>" required>
                                    </div> -->
                                    <!-- <div class="mb-3 ">
                                        <label for="nama" class="form-label">Nama:</label>
                                        <input type="text" class="form-control" id="nama" placeholder="Enter Nama" name="nama" value="<?php //echo $nama ?>" required>
                                    </div> -->
                                    <!-- <div class="mb-3 ">
                                        <label for="alamat">Alamat:</label>
                                        <textarea class="form-control" rows="5" id="alamat" name="alamat"><?php // echo $alamat ?></textarea>
                                    </div>
                                    <div class="mb-3 ">
                                        <label for="kota" class="form-label">Kota:</label>
                                        <input type="text" class="form-control" id="username" placeholder="Enter Kota" name="kota" value="<?php //echo $kota ?>">
                                    </div> -->
                                    <div class="mb-3 ">
                                        <label for="tarif" class="form-label">Tarif:</label>
                                        <input type="number" class="form-control" id="tarif" placeholder="Enter Tarif" name="tarif" value="<?php echo $tarif ?>">
                                    </div>
                                    <!-- <div class="mb-3 ">
                                        <label for="level" class="form-label">Level:</label>
                                        <select class="form-select" name="level">
                                            <option value="">Level</option>
                                            <?php
                                            $lv=array("admin","bendahara","petugas","warga");
                                            foreach($lv as $lv2){
                                                if ($level == $lv2) $sel="SELECTED";
                                                else $sel="";
                                                echo "<option value=$lv2 $sel>".ucwords($lv2)."</option>";
                                            }
                                            ?>
                                            
                                        </select>
                                    </div> -->
                                    <div class="mb-3">
                                        <label for="tipe" class="form-label">Tipe:</label>
                                        <select class="form-select" name="tipe">
                                            <option value="">Tipe</option>
                                            <?php
                                            $ta=array("RT","kost");
                                            foreach($ta as $ta2){
                                                if ($tipe == $ta2) $sel="SELECTED";
                                                else $sel="";
                                                echo "<option value=$ta2 $sel>".ucwords($ta2)."</option>";
                                            }
                                            ?>     
                                        </select>
                                    </div>
                                    <?php
                                    $st = array("AKTIF", "TDK AKTIF");
                                    foreach ($st as $st2) {
                                        $status = $status ?? "";
                                        if ($status == $st2) $sel = "CHECKED";
                                        else $sel = "";
                                        echo "<div class=\"form-check form-check-inline\">
                                            <input type=radio class=form-check-input id=radio_$st2 name=status value=\"$st2\" $sel>
                                            <label class=form-check-label for=status>$st2</label>
                                        </div>";
                                    }
                                    ?>
                                    <div class="mt-3">
                                        <button type="simpan" class="btn btn-primary" name="tombol" value="tarif_add">Simpan</button>
                                    </div>
                                    
                                </form>

                            </div>
                        </div>
                        <div class="card mb-4" id="catat_meter_add">
                            <div class="card-header">
                                <i class="fas fa-solid fa-water text-primary fa-fade me-2"></i>
                                Meter
                            </div>
                            <div class="card-body">
                                <?php
                                    if ($e[1] == "catat_meter_edit&no") $dis = 'disabled';
                                    else $dis = "";
                                ?>
                                <form method="post" class="needs-validation" id="catat_meter_form">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Nama Warga:</label>
                                        <select class="form-select" name="username" required <?php echo $dis ?>>
                                            <option value="">Nama Warga</option>
                                            <?php
                                            $qw=mysqli_query($koneksi, "SELECT username, nama FROM user WHERE level='warga'" );
                                            while($dw=mysqli_fetch_row($qw)) {
                                                if ($username == $dw[0]) $sel="SELECTED";
                                                else $sel="";
                                                echo "<option value=$dw[0] $sel>$dw[1]</option>";
                                            }
                                            ?>     
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="meter_awal" class="form-label">Meter Awal (m<sup>3) :</label>
                                        <input type="text" class="form-control" id="meter_awal" placeholder="Enter Meter Awal" name="meter_awal" value="<?php echo $meter_awal ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="meter_akhir" class="form-label">Meter Akhir (m<sup>3) :</label>
                                        <input type="text" class="form-control" id="meter_akhir" placeholder="Enter Meter Akhir" name="meter_akhir" value="<?php echo $meter_akhir ?>" required>
                                    </div>
                                    <?php
                                    if ($lvl_log2 == "admin" || $lvl_log2 == "bendahara"){
                                        $stl = array("LUNAS", "BLM LUNAS");
                                        foreach ($stl as $stl2) {
                                            if ($status == $stl2) $sel = "CHECKED";
                                            else $sel = "";
                                            echo "<div class=\"form-check form-check-inline\">
                                                <input type=radio class=form-check-input id=radio2_$stl2 name=status value=\"$stl2\" $sel>
                                                <label class=form-check-label for=status>$stl2</label>
                                            </div>";
                                        }
                                    }
                                    ?>
                                    <div class="mt-3">
                                        <button type="simpan" class="btn btn-primary" name="tombol" value="catat_meter_add">Simpan</button>
                                    </div>
                                    
                                </form>

                            </div>
                        </div>
                        
                        <!-- The Modal -->
                        <div class="modal fade" id="myModal">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h4 class="modal-title">Konfirmasi Hapus Data</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- Modal body -->
                                    <div class="modal-body">
                                    </div>

                                    <!-- Modal footer -->
                                    <div class="modal-footer">
                                        <form method="post">
                                            <button type="submit" name="tombol" value="user_hapus" class="btn btn-danger" data-bs-dismiss="modal">Ya</button>
                                        </form>        
                                        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Tidak</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mb-4" id="user_list">
                            <div class="card-header">
                                <i class="fas fa-users text-primary fa-fade me-2"></i>
                                Data User
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Username</th>
                                            <th>Nama</th>
                                            <th>Alamat</th>
                                            <th>Kota</th>
                                            <th>Level</th>
                                            <th>Tipe</th>
                                            <th>Status</th>
                                            <th>Telepon</th>
                                            <th>Actions</th> <!-- Added Actions column -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q = mysqli_query($koneksi, "SELECT * FROM user ORDER BY level ASC");
                                        while ($d = mysqli_fetch_row($q)) {
                                            $user = $d[0];
                                            $pass = $d[1];
                                            $nama = $d[2];
                                            $alamat = $d[3];
                                            $kota = $d[4]; // Assuming this is the 'Kata' field
                                            $level = $d[5];
                                            $tipe = $d[6];
                                            $status = $d[7];
                                            $tlp = $d[8];
                                            echo "<tr>
                                                    <td>$user</td>
                                                    <td>$nama</td>
                                                    <td>$alamat</td>
                                                    <td>$kota</td>
                                                    <td>$level</td>
                                                    <td>$tipe</td>
                                                    <td>$status</td>
                                                    <td>$tlp</td>
                                                    <td>
                                                        <a href=index.php?p=user_edit&user=$user><button type=\"button\" class=\"btn btn-outline-success btn-sm\">Ubah</button></a>
                                                        <button type=\"button\" class=\"btn btn-outline-danger btn-sm\"data-bs-toggle=modal data-bs-target=#myModal data-user=$user>Hapus</button>
                                                    </td>
                                                </tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card mb-4" id="tarif_list">
                            <div class="card-header">
                                <i class="fas fa-money-bill-transfer text-primary fa-fade me-2"></i>
                                Data Tarif
                            </div>
                            <div class="card-body">
                                <table id="tarif_table">
                                    <thead>
                                        <tr>
                                            <th>Kode Tarif</th>
                                            <th>Tipe</th>
                                            <th>Tarif</th>
                                            <th>Status</th>
                                            <th>Actions</th> <!-- Added Actions column -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q = mysqli_query($koneksi, "SELECT kd_tarif,tipe,tarif,status FROM tarif ORDER BY kd_tarif ASC");
                                        while ($d = mysqli_fetch_row($q)) {
                                            $kd_tarif = $d[0];
                                            $tipe = $d[1];
                                            $tarif = $d[2];
                                            $status = $d[3];
                                            echo "<tr>
                                                    <td>$kd_tarif</td>
                                                    <td>$tipe</td>
                                                    <td>$tarif</td>
                                                    <td>$status</td>
                                                    <td>
                                                        <a href=index.php?p=tarif_edit&kd_tarif=$kd_tarif><button type=\"button\" class=\"btn btn-outline-success btn-sm\">Ubah</button></a>
                                                        <button type=\"button\" class=\"btn btn-outline-danger btn-sm\"data-bs-toggle=modal data-bs-target=#myModal data-kd_tarif=$kd_tarif>Hapus</button>
                                                    </td>
                                                </tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div> 
                        </div>
                        <div class="card mb-4" id="catat_meter_list"> 
                            <div class="card-header">
                                <i class="fas fa-solid fa-water text-primary fa-fade me-2"></i>
                                Data Meter
                            </div>
                            <div class="card-body">
                                <table id="catat_meter_table">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Tipe</th>
                                            <th>Tanggal & Waktu</th>
                                            <th>Meter Awal m<sup>3</th>
                                            <th>Meter Akhir m<sup>3</th>
                                            <th>Pemakaian m<sup>3</th>
                                            <?php
                                            // Tampilkan kolom Status hanya untuk admin dan bendahara
                                            if ($lvl_log2 == "admin" || $lvl_log2 == "bendahara") {
                                                echo "<th>Tagihan <sup>Rp</sup></th>
                                                      <th>Status</th>";
                                            }
                                            ?>
                                            <th>Actions</th> <!-- Added Actions column -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q = mysqli_query($koneksi, "SELECT * FROM pemakaian ORDER BY tgl DESC, username ASC");
                                        while ($d = mysqli_fetch_row($q)) {
                                            $no = $d[0];
                                            $dt_user2 = $air->dt_user($d[1]);
                                            $nama = $dt_user2[0];
                                            $tipe_user = $dt_user2[3];
                                            $meter_awal = $d[2];
                                            $meter_akhir = $d[3];
                                            $pemakaian = $d[4];
                                            $tgl = $air->tgl_rvrs($d[5]);
                                            $waktu = $d[6];
                                            $tagihan = $d[8];
                                            $status = $d[9];

                                            $tgl_tabel=date_create($d[5]);
                                            $tgl_rn=date_create();
                                            $diff=date_diff($tgl_tabel, $tgl_rn);
                                            $selisih=$diff->days;
                                            $lvl_log=$dt_user[2];

                                            echo "<tr>
                                                    <td>$nama</td>
                                                    <td>$tipe_user</td>
                                                    <td>$tgl $waktu | ". date("Y-m-d")." $selisih hari</td>
                                                    <td>$meter_awal</td>
                                                    <td>$meter_akhir</td>
                                                    <td>$pemakaian</td>";
                                                    if ($lvl_log2 == "admin" || $lvl_log2 == "bendahara") {
                                                        // Format tagihan sebagai Rupiah
                                                        $formattedTagihan = "Rp " . number_format($tagihan, 0, ',', '.');
                                                        
                                                        echo "<td>$formattedTagihan</td>";
                                                        
                                                        if ($status == "LUNAS") {
                                                            echo "<td><span class='badge bg-success'>LUNAS</span></td>";
                                                        } else {
                                                            echo "<td><span class='badge bg-danger'>BLM LUNAS </span></td>";
                                                        }
                                                    }

                                            if ($lvl_log=="admin" || $lvl_log=="bendahara"){
                                                echo "<td>
                                                        <a href=index.php?p=catat_meter_edit&no=$no><button type=\"button\" class=\"btn btn-outline-success btn-sm\">Ubah</button></a>
                                                        <button type=\"button\" class=\"btn btn-outline-danger btn-sm\"data-bs-toggle=modal data-bs-target=#myModal data-no=$no>Hapus</button>
                                                </td>";
                                            } else {
                                                if ($selisih<=30){
                                                echo "<td>
                                                        <a href=index.php?p=catat_meter_edit&no=$no><button type=\"button\" class=\"btn btn-outline-success btn-sm\">Ubah</button></a>
                                                        <button type=\"button\" class=\"btn btn-outline-danger btn-sm\"data-bs-toggle=modal data-bs-target=#myModal data-no=$no>Hapus</button>
                                                </td>";
                                                } else {
                                                    echo "<td></td>";    
                                                }
                                                    echo "</tr>";
                                            }
                                        }
                                        
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                    </div>
                    <div class="card mb-4" id="warga_list">
                            <div class="card-header">
                                <i class="fas fa-solid fa-chart-simple text-primary fa-fade me-2"></i>
                                Data Pemakaian dan Pembayaran
                            </div>
                            <div class="card-body">
                                <table id="warga_table">
                                    <thead>
                                        <tr>
                                            <th>Waktu Pencatatan Meter</th>
                                            <th>Kode Tarif</th>
                                            <th>Tarif</th>
                                            <th>Meter Awal m<sup>3</th>
                                            <th>Meter Akhir m<sup>3</th>
                                            <th>Pemakaian m<sup>3</th>
                                            <th>Tagihan <sup>Rp</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($lvl_log2 == "warga") {
                                            $user = $_SESSION['user']; // atau variabel yang kamu pakai untuk login user
                                            $q = mysqli_query($koneksi, "SELECT * FROM pemakaian WHERE username='$user' ORDER BY tgl DESC");
                                        } else {
                                            $q = mysqli_query($koneksi, "SELECT * FROM pemakaian ORDER BY tgl DESC, username ASC");
                                        }
                                        while ($d = mysqli_fetch_row($q)) {
                                            $no = $d[0];
                                            $dt_user2 = $air->dt_user($d[1]);
                                            $nama = $dt_user2[0];
                                            $tipe_user = $dt_user2[3];
                                            $meter_awal = $d[2];
                                            $meter_akhir = $d[3];
                                            $pemakaian = $d[4];
                                            $tgl = $air->tgl_rvrs($d[5]);
                                            $waktu = $d[6];
                                            $kd_tarif = $d[7];
                                            $tagihan = $d[8];
                                            $status = $d[9];
                                            $tarif=$air->kdtarif_to_tarif($kd_tarif);

                                            $tgl_tabel=date_create($d[5]);
                                            $tgl_rn=date_create();
                                            $diff=date_diff($tgl_tabel, $tgl_rn);
                                            $selisih=$diff->days;
                                            $lvl_log=$dt_user[2];

                                            echo "<tr>
                                                <td>$tgl $waktu</td>
                                                <td>$kd_tarif</td>
                                                <td>$tarif</td>
                                                <td>$meter_awal</td>
                                                <td>$meter_akhir</td>
                                                <td>$pemakaian</td>
                                                <td>Rp " . number_format($tagihan, 0, ',', '.') . "</td>";

                                        if ($status == "LUNAS") {
                                            echo "<td><span class='badge bg-success'>LUNAS</span></td>";
                                        } else {
                                            echo "<td><span class='badge bg-danger'>BLM LUNAS</span></td>";
                                        }

                                        echo "</tr>";

                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                    </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Seen Company 2025</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <!-- <script src="../assets/demo/chart-area-demo.js"></script> -->
        <!-- <script src="../assets/demo/chart-bar-demo.js"></script> -->
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="../js/datatables-simple-demo.js"></script>
    </body>
</html>