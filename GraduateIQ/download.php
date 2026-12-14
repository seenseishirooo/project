<?php
require __DIR__.'/lib.php';
$file=$_GET['file']??'';
if($file==='dataset') {$path=STORE.'/dataset.csv';$name='dataset_kelulusan_mahasiswa.csv';}
elseif($file==='template') {$path=ROOT.'/template_predictions.csv';$name='template_prediksi.csv';}
else {http_response_code(404);exit('File tidak tersedia');}
if(!is_file($path)){http_response_code(404);exit('File tidak ditemukan');}
header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="'.$name.'"');header('Content-Length: '.filesize($path));header('X-Content-Type-Options: nosniff');readfile($path);
