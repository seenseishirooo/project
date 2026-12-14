<?php
session_start();
//hapus semua sesi
session_destroy();
//redirect ke login page
echo "<script>window.location.replace('../index.php')</script>";
?>