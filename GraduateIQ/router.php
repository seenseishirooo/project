<?php
// Optional development router when using php -S 127.0.0.1:8000 router.php
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if(preg_match('~^/storage(?:/|$)~i',$path)){http_response_code(403);exit('Akses ditolak');}
$file=__DIR__.$path;
if($path!=='/'&&is_file($file))return false;
require __DIR__.'/index.php';
