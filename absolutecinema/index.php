<?php
//koneksi
// $koneksi=mysqli_connect("localhost","user_air","#Us3r_A1r_2025#","air");
// if(!$koneksi) echo "Koneksi Gagal";
include './assets/func.php';
$air = new klas_air;
$koneksi = $air->koneksi();

//data user
// $pass = password_hash("petugas", PASSWORD_DEFAULT);
// mysqli_query($koneksi,"INSERT INTO user(username,password,nama,alamat,kota,level,tipe,status,tlp)VALUES('petugas','$pass','Petugas Pencatat Air','Polines','Semarang','petugas','-','AKTIF','024111')");
// if (mysqli_affected_rows($koneksi)>0) echo "Data Berhasil di Input";
// else echo "Data Gagal di Input";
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
        <link rel="shortcut icon" href="favicon.ico">
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body style="background-image: url('bg.jpg'); background-size: cover; background-position: center;">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                            
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Login</h3></div>
                                    <div class="card-body">
                                        <?php
                                        if  (isset($_POST['tombol'])){
                                            $username=$_POST['user'];
                                            $password=$_POST['password'];
                                            // echo "user: $username & pass: $password";
                                            // cek user
                                            $qc=mysqli_query($koneksi,"SELECT username,password FROM user WHERE username= '$username'");
                                            $dc=mysqli_fetch_row($qc);

                                            if (!empty($dc[0])) $user_cek=$dc[0];
                            
                                            if (!empty($user_cek)) {
                                                // cek pass
                                                $pass_cek=$dc[1];
                                                //verif pass
                                                if (password_verify($password, $pass_cek)) {
                                                    //daftarkan session
                                                    session_start();
                                                    $_SESSION['user']=$username;
                                                    $_SESSION['pass']=$password;

                                                    //redirect
                                                    echo "<script>window.location.replace('./login/index.php')</script>";

                                                }else{
                                                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                                                        <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                        <strong>Password</strong> Salah!
                                                    </div>";
                                                }
                                            }
                                            else {
                                                echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                                                        <button type=button class=btn-close data-bs-dismiss=alert></button>
                                                        <strong>Username</strong> tidak ada!
                                                    </div>";
                                            }
                                        }

                                        ?>
                                        <form method="post" class="needs-validation">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputUser" type="text" placeholder="username" name="user" required />
                                                <label for="inputUser">Username</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputPassword" type="password" placeholder="Password" name="password" required />
                                                <label for="inputPassword">Password</label>
                                            </div>
                                            <!-- <div class="form-check mb-3">
                                                <input class="form-check-input" id="inputRememberPassword" type="checkbox" value="" />
                                                <label class="form-check-label" for="inputRememberPassword">Remember Password</label>
                                            </div> -->
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <input type="submit" name="tombol" value="Login" class="btn btn-primary">
                                                <a href="profile/index.php" class="btn btn-outline-primary btn-sm">Profile</a>
                                            </div>
                                        </form>
                                    </div>
                                    
                        
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <!-- <div id="layoutAuthentication_footer">
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; syahrulberilman 2025</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div> -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
