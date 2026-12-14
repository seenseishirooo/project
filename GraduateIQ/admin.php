<?php
require __DIR__.'/lib.php';
$error='';$notice=$_SESSION['notice']??'';unset($_SESSION['notice']);$action=(string)($_POST['action']??'');
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_ok())$error='Token keamanan tidak valid. Silakan muat ulang halaman.';
 elseif($action==='setup'&&!has_admin()){
   $pw=(string)($_POST['password']??'');$confirm=(string)($_POST['confirm']??'');
   if(strlen($pw)<8)$error='Password admin harus memiliki minimal 8 karakter.';
   elseif($pw!==$confirm)$error='Konfirmasi password tidak cocok.';
   elseif(!json_write(STORE.'/auth.json',['password_hash'=>password_hash($pw,PASSWORD_DEFAULT)]))$error='Penyimpanan akun gagal. Periksa izin tulis folder storage.';
   else {session_regenerate_id(true);$_SESSION['admin']=true;$_SESSION['notice']='Akun admin berhasil dibuat. Silakan isi data penelitian.';go('admin.php');}
 }
 elseif($action==='login'&&has_admin()){
   $auth=json_read(STORE.'/auth.json');
   if(password_verify((string)($_POST['password']??''),(string)($auth['password_hash']??''))){session_regenerate_id(true);$_SESSION['admin']=true;$_SESSION['notice']='Berhasil masuk ke panel admin.';go('admin.php');}
   else $error='Password salah.';
 }
 elseif($action==='logout'&&logged()){
   $_SESSION['admin']=false;session_regenerate_id(true);go('admin.php');
 }
 elseif(!logged()) $error='Masuk terlebih dahulu untuk mengubah data.';
 elseif(in_array($action,['project','metrics','insights'],true)){
    $c=cfg();
    if($action==='project'){
      foreach(['title','subtitle','algorithm','dataset_source','evaluation_note','label0','label1','method'] as $k)if(array_key_exists($k,$_POST))$c[$k]=trim((string)$_POST[$k]);
      if($c['label0']===''||$c['label1']==='')$error='Nama label tidak boleh kosong.';
    }elseif($action==='metrics'){
      foreach(['accuracy','precision','recall','f1','auc'] as $key){
        $v=str_replace(',','.',trim((string)($_POST[$key]??'')));
        if(!is_numeric($v)||(float)$v<0||(float)$v>1){$error='Metrik '.$key.' harus berada pada rentang 0 hingga 1.';break;}
        $c[$key]=(float)$v;
      }
      $v=str_replace(',','.',trim((string)($_POST['logloss']??'')));if(!$error){if(!is_numeric($v)||(float)$v<0)$error='Log loss tidak valid.';else $c['logloss']=(float)$v;}
      for($i=0;$i<2;$i++)for($j=0;$j<2;$j++){$id='matrix_'.$i.$j;$v=(string)($_POST[$id]??'');if(!ctype_digit($v)){$error='Seluruh nilai confusion matrix harus bilangan bulat tidak negatif.';break 2;}$c['matrix'][$i][$j]=(int)$v;}
    }else{
      foreach(['insight1','insight2','insight3','conclusion'] as $key)$c[$key]=trim((string)($_POST[$key]??''));
    }
    if(!$error){$c['updated_at']=date('Y-m-d');if(!json_write(STORE.'/config.json',$c))$error='Gagal menyimpan. Folder storage harus dapat ditulis oleh PHP.';else{$_SESSION['notice']='Perubahan berhasil disimpan dan langsung tampil di dashboard.';go('admin.php');}}
 }
 elseif($action==='team') {
   $team=team_profiles();
   foreach ([1,2] as $member) {
     $i=$member-1;
     foreach (['name'=>80,'nim'=>40,'program'=>120,'role'=>80,'bio'=>900] as $key=>$max) {
       $input=trim((string)($_POST['member_'.$member.'_'.$key]??''));
       if (strlen($input)>$max*4) $error='Teks '.$key.' anggota '.$member.' terlalu panjang.';
       elseif (($key==='name' || $key==='bio') && $input==='') $error='Nama dan perkenalan kedua anggota wajib diisi.';
       else $team[$i][$key]=$input;
     }
   }
   $uploads=[];
   if (!$error) foreach ([1,2] as $member) {
     $f=$_FILES['member_'.$member.'_photo']??null;
     if (!$f || ($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) continue;
     if ($f['error']!==UPLOAD_ERR_OK) {$error='Upload foto anggota '.$member.' gagal. Periksa batas unggahan PHP.';break;}
     if ($f['size']>5*1024*1024 || $f['size']<100) {$error='Foto maksimal 5 MB per orang.';break;}
     $info=@getimagesize($f['tmp_name']);
     $types=[IMAGETYPE_JPEG=>['jpg','image/jpeg'],IMAGETYPE_PNG=>['png','image/png'],IMAGETYPE_WEBP=>['webp','image/webp']];
     $t=$info[2]??0;
     if (!isset($types[$t]) || ($info[0]??0)>6000 || ($info[1]??0)>6000) {$error='Foto harus JPG, PNG, atau WebP dengan dimensi maksimal 6000 px.';break;}
     $uploads[$member]=['tmp'=>$f['tmp_name'],'name'=>'profile_'.$member.'.'.$types[$t][0]];
   }
   if (!$error) {
     foreach ($uploads as $member=>$file) {
       $dest=STORE.'/'.$file['name'];
       if (!move_uploaded_file($file['tmp'],$dest)) {$error='Tidak dapat menyimpan foto. Periksa izin tulis folder storage.';break;}
       $team[$member-1]['photo']=$file['name'];
     }
     if (!$error) {
       if (!json_write(STORE.'/team.json',$team)) $error='Profil belum berhasil disimpan. Periksa izin tulis folder storage.';
       else {
         foreach ($uploads as $member=>$file) foreach (['jpg','png','webp'] as $ext) {
           if ('profile_'.$member.'.'.$ext!==$file['name']) @unlink(STORE.'/profile_'.$member.'.'.$ext);
         }
         $_SESSION['notice']='Kedua profil berhasil diperbarui, termasuk foto yang diunggah.';
         go('admin.php#profil-tim');
       }
     }
   }
 }
 elseif($action==='dataset_upload'){
   if(!isset($_FILES['dataset'])||($_FILES['dataset']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)$error='File CSV tidak berhasil diunggah. Periksa batas upload_max_filesize pada PHP/XAMPP.';
   else{
     $f=$_FILES['dataset'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
     if($ext!=='csv'||$f['size']>30*1024*1024)$error='Pilih file CSV berukuran maksimal 30 MB.';
     else{
        $new=STORE.'/new-dataset-'.bin2hex(random_bytes(4)).'.tmp';
        if(!move_uploaded_file($f['tmp_name'],$new))$error='Gagal menyalin file yang diunggah.';
        else{
          $agg=recalc_analytics($new);
          if(!$agg){$error='Format CSV tidak cocok. Dataset asli tidak diubah.';@unlink($new);}
          else{
            if(!@rename($new,STORE.'/dataset.csv')){$error='Tidak dapat menyimpan CSV baru.';@unlink($new);}
            elseif(!json_write(STORE.'/analytics.json',$agg))$error='CSV berubah, tetapi ringkasan belum tersimpan. Periksa izin folder.';
            else {$_SESSION['notice']='CSV baru berhasil diproses: '.n($agg['total']).' data.';go('admin.php');}
          }
        }
     }
   }
 }
 elseif($action==='predictions_upload'){
   if(!isset($_FILES['predictions'])||($_FILES['predictions']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)$error='File CSV prediksi gagal diunggah.';
   else{
     $f=$_FILES['predictions'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
     if($ext!=='csv'||$f['size']>30*1024*1024)$error='CSV maksimal 30 MB.';
     else{
       $fp=@fopen($f['tmp_name'],'rb');$header=$fp?fgetcsv($fp, 0, ',', '"', ''):[];
       if(isset($header[0]))$header[0]=preg_replace('/^\xEF\xBB\xBF/','',$header[0]);
       $ix=array_search('actual',$header?:[],true);$iy=array_search('prediksi',$header?:[],true);$ok=$ix!==false&&$iy!==false;$count=0;$sums=[[0,0],[0,0]];
       if($ok){while(($row=fgetcsv($fp, 0, ',', '"', ''))!==false){if(count($row)<=max($ix,$iy)||!in_array($row[$ix],['0','1'],true)||!in_array($row[$iy],['0','1'],true)){$ok=false;break;}$sums[(int)$row[$ix]][(int)$row[$iy]]++;$count++;if($count>100000){$ok=false;break;}}}
       if($fp)fclose($fp);
       if(!$ok||$count===0)$error='Format Predictions harus memiliki kolom actual dan prediksi dengan nilai 0 atau 1.';
       elseif(!@move_uploaded_file($f['tmp_name'],STORE.'/predictions.csv'))$error='Gagal menyimpan CSV prediksi.';
       else {
         $_SESSION['notice']='Berhasil memasukkan '.n($count).' hasil prediksi. '.(($sums===cfg()['matrix'])?'Confusion matrix cocok dengan ringkasan.':'Catatan: confusion matrix CSV prediksi berbeda dari nilai ringkasan, mohon dicek.');go('admin.php');
       }
     }
   }
 }
}
$c=cfg();$s=stats();$m=$c['matrix']??[[0,0],[0,0]];$team=team_profiles();
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Panel Admin · GraduateIQ</title><link rel="stylesheet" href="assets/style.css?v=3"></head><body class="admin-page">
<?php if(!logged()):?>
<div class="auth-wrap"><div class="auth-card"><div class="auth-brand"><span class="brand-mark"><?=icon('graduation-cap',24)?></span><strong>GraduateIQ</strong></div><h1><?=has_admin()?'Masuk Panel Admin':'Buat Akun Admin'?></h1><p><?=has_admin()?'Gunakan password yang sudah dibuat untuk mengelola isi dashboard.':'Langkah pertama: buat password pribadi. Tidak ada password bawaan dari aplikasi.'?></p>
<?php if($error):?><div class="form-message error"><?=h($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="<?=has_admin()?'login':'setup'?>"><div class="form-control"><label>Password admin</label><input type="password" name="password" required minlength="8" autocomplete="<?=has_admin()?'current-password':'new-password'?>" placeholder="Minimal 8 karakter"></div><?php if(!has_admin()):?><div class="form-control"><label>Konfirmasi password</label><input type="password" name="confirm" required minlength="8" autocomplete="new-password" placeholder="Ulangi password"></div><?php endif;?><button type="submit" class="submit-btn full"><?=has_admin()?'Masuk ke Dashboard Admin':'Buat Akun & Lanjut'?> <?=icon('arrow-up-right',16)?></button></form><div class="admin-inline-buttons"><a class="outline-link" href="index.php">← Kembali ke Dashboard</a></div></div></div>
<?php else:?>
<header class="admin-top"><div class="admin-top-inner"><div><h1>Panel Admin GraduateIQ</h1><p>Edit data penelitian dan kelola impor CSV tanpa mengubah kode PHP.</p></div><div class="admin-nav"><a href="index.php"><?=icon('layout-dashboard',16)?> Dashboard</a><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="logout"><button type="submit"><?=icon('log-out',16)?> Keluar</button></form></div></div></header>
<main class="admin-main"><h2>Pengelolaan Data Penelitian</h2><p class="admin-sub">Seluruh perubahan tersimpan dalam folder <code>storage/</code> dan otomatis tampil pada dashboard.</p>
<?php if($notice):?><div class="form-message success"><?=h($notice)?></div><?php endif;?><?php if($error):?><div class="form-message error"><?=h($error)?></div><?php endif;?>
<div class="admin-stats"><div class="admin-stat"><small>Total dataset</small><b><?=n($s['total']??0)?></b></div><div class="admin-stat"><small>Akurasi model</small><b><?=pct((float)$c['accuracy'])?></b></div><div class="admin-stat"><small>Data testing</small><b><?=n(array_sum(array_map('array_sum',$m)))?></b></div><div class="admin-stat"><small>CSV Predictions</small><b><?=is_file(STORE.'/predictions.csv')?'Ada':'Belum ada'?></b></div></div>
<section class="admin-card" id="profil-tim"><h3>01 — About Me / Profil Dua Anggota</h3><p>Isikan identitas, perkenalan singkat, dan unggah foto masing-masing anggota. Foto mendukung JPG, PNG, WebP (maksimal 5 MB per foto). Perubahan langsung tampil di menu <a href="index.php?page=team" style="color:#2266d7;font-weight:700">About Me</a>.</p>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="team">
<div class="team-admin-grid">
<?php foreach($team as $i=>$member): $num=$i+1;$preview=team_photo_url($num,$member); ?>
<div class="team-admin-member"><div class="team-admin-member-title"><span class="team-admin-num"><?=$num?></span><div><strong>Anggota <?=$num?></strong><small>Identitas dan foto profil</small></div></div>
<div class="team-admin-picture"><?php if($preview):?><img src="<?=h($preview)?>" alt="Foto saat ini anggota <?=$num?>"><?php else:?><?=icon('user-round',44)?><span>Belum ada foto</span><?php endif;?></div>
<div class="form-control"><label for="m<?=$num?>name">Nama lengkap *</label><input id="m<?=$num?>name" type="text" name="member_<?=$num?>_name" required maxlength="80" value="<?=h($member['name'])?>" placeholder="Nama lengkap"></div>
<div class="form-control"><label for="m<?=$num?>nim">NIM</label><input id="m<?=$num?>nim" type="text" name="member_<?=$num?>_nim" maxlength="40" value="<?=h($member['nim'])?>" placeholder="Nomor induk mahasiswa"></div>
<div class="form-control"><label for="m<?=$num?>program">Program studi</label><input id="m<?=$num?>program" type="text" name="member_<?=$num?>_program" maxlength="120" value="<?=h($member['program'])?>" placeholder="Contoh: D4 Teknik Telekomunikasi"></div>
<div class="form-control"><label for="m<?=$num?>role">Peran di proyek</label><input id="m<?=$num?>role" type="text" name="member_<?=$num?>_role" maxlength="80" value="<?=h($member['role'])?>" placeholder="Contoh: Analisis Data"></div>
<div class="form-control"><label for="m<?=$num?>bio">Perkenalan singkat *</label><textarea id="m<?=$num?>bio" name="member_<?=$num?>_bio" rows="4" maxlength="900" required placeholder="Perkenalkan diri dalam 2–4 kalimat"><?=h($member['bio'])?></textarea></div>
<div class="form-control"><label for="m<?=$num?>photo">Upload foto profil</label><input id="m<?=$num?>photo" type="file" name="member_<?=$num?>_photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><span class="form-help">Kosongkan untuk mempertahankan foto sebelumnya. Saran foto portrait rasio 4:5.</span></div>
</div>
<?php endforeach; ?>
</div><button type="submit" class="submit-btn"><?=icon('check-circle',17)?> Simpan Kedua Profil</button></form></section>
<section class="admin-card"><h3>02 — Identitas Penelitian</h3><p>Penamaan label kelas belum dikonfirmasi. Isilah sesuai arti 0 dan 1 pada penelitianmu.</p><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="project"><div class="form-grid">
<?php foreach([['title','Judul penelitian'],['subtitle','Deskripsi singkat'],['algorithm','Algoritma machine learning'],['dataset_source','Sumber dataset'],['method','Metode training/testing'],['evaluation_note','Keterangan pengujian'],['label0','Arti label 0'],['label1','Arti label 1']] as [$key,$label]):?><div class="form-control"><label for="<?=h($key)?>"><?=h($label)?></label><input type="text" id="<?=h($key)?>" name="<?=h($key)?>" value="<?=h($c[$key]??'')?>" maxlength="255"></div><?php endforeach;?></div><button class="submit-btn" type="submit"><?=icon('edit',16)?> Simpan identitas</button></form></section>
<section class="admin-card"><h3>03 — Metrik & Confusion Matrix</h3><p>Nilai berdasarkan hasil pengujian sebelumnya. Input metrik berbentuk desimal 0–1 (misalnya 0.4941), bukan persen.</p><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="metrics"><div class="metric-form">
<?php foreach([['accuracy','Accuracy'],['precision','Precision'],['recall','Recall'],['f1','F1-Score'],['auc','ROC-AUC'],['logloss','Log Loss']] as [$key,$label]):?><div class="form-control"><label><?=h($label)?></label><input type="number" name="<?=h($key)?>" step="0.0001" min="0" <?=$key==='logloss'?'':'max="1"'?> required value="<?=h($c[$key]??0)?>"></div><?php endforeach;?></div>
<h3 style="margin-top:24px">Confusion Matrix (baris aktual, kolom prediksi)</h3><p>Urutan sel mengikuti [Aktual 0/Prediksi 0, Aktual 0/Prediksi 1, Aktual 1/Prediksi 0, Aktual 1/Prediksi 1].</p><div class="table-wrap"><table class="data-table admin-table"><thead><tr><th>Aktual \ Prediksi</th><th>Prediksi 0</th><th>Prediksi 1</th></tr></thead><tbody><?php for($i=0;$i<2;$i++):?><tr><td><strong>Aktual <?=$i?></strong></td><?php for($j=0;$j<2;$j++):?><td><input type="number" min="0" step="1" required name="matrix_<?=$i.$j?>" value="<?=h($m[$i][$j])?>"></td><?php endfor;?></tr><?php endfor;?></tbody></table></div><button class="submit-btn" type="submit"><?=icon('edit',16)?> Simpan evaluasi model</button></form></section>
<section class="admin-card"><h3>04 — Insight & Kesimpulan</h3><p>Isi temuan dan interpretasi tanpa mengubah file kode.</p><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="insights"><div class="form-grid"><?php foreach([['insight1','Insight 1 — akurasi'],['insight2','Insight 2 — ROC-AUC'],['insight3','Insight 3 — korelasi'],['conclusion','Kesimpulan penelitian']] as [$key,$label]):?><div class="form-control span2"><label><?=h($label)?></label><textarea name="<?=h($key)?>" rows="3" maxlength="4000"><?=h($c[$key]??'')?></textarea></div><?php endforeach;?></div><button class="submit-btn" type="submit"><?=icon('edit',16)?> Simpan interpretasi</button></form></section>
<section class="admin-card"><h3>05 — Impor Dataset Baru (opsional)</h3><p>Dataset asli 100.000 baris sudah disertakan. Unggah file lain hanya jika perlu mengganti data. Statistik grafik akan dihitung ulang dari file baru.</p><div class="admin-warning">Perhatian: penggantian CSV akan menimpa dataset lama. Pastikan urutan dan nama 10 kolom masih sesuai. File dengan format tidak sesuai akan ditolak tanpa mengganti dataset.</div><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="dataset_upload"><div class="upload-area"><div class="form-control"><label>Pilih file dataset (.csv)</label><input type="file" accept=".csv,text/csv" name="dataset" required><span class="form-help">Maksimal 30 MB. File asli berukuran ±6 MB dan sudah aktif. Jika upload gagal, cek batas pada php.ini XAMPP.</span></div></div><button type="submit" class="submit-btn"><?=icon('upload',16)?> Impor & hitung ulang statistik</button></form></section>
<section class="admin-card"><h3>06 — Impor Hasil Predictions</h3><p>CSV Predictions tidak diberikan pada hasil pengujian, jadi tabel individual masih menampilkan data asli saja. Jika kamu memiliki hasil per baris, unggah file dengan kolom wajib <strong>actual</strong> dan <strong>prediksi</strong> berisi 0/1.</p><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="predictions_upload"><div class="upload-area"><div class="form-control"><label>Pilih CSV Predictions (.csv)</label><input type="file" accept=".csv,text/csv" name="predictions" required><span class="form-help">Dapat berisi kolom tambahan seperti id. Jika confusion matrix hasil file berbeda dari pengujian awal, sistem akan memberikan peringatan.</span></div></div><button type="submit" class="submit-btn"><?=icon('upload',16)?> Unggah Predictions</button><div class="admin-inline-buttons"><a class="outline-link" href="download.php?file=template">Unduh template CSV prediksi</a></div></form></section>
<div class="admin-foot">GraduateIQ V3 · Semua fitur dasar berjalan lokal tanpa koneksi internet dan tanpa konfigurasi database tambahan.</div></main>
<?php endif;?></body></html>
