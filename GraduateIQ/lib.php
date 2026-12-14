<?php
declare(strict_types=1);
// GraduateIQ V2 — PHP 8+, works on XAMPP without a database server.
define('ROOT', __DIR__);
define('STORE', ROOT.'/storage');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function json_read(string $file, array $fallback=[]): array {
  if (!is_file($file)) return $fallback;
  $raw = @file_get_contents($file); $v=json_decode($raw ?: '',true);
  return is_array($v) ? $v : $fallback;
}
function json_write(string $file, array $value): bool {
  $tmp=$file.'.'.bin2hex(random_bytes(4)).'.tmp';
  $ok=@file_put_contents($tmp,json_encode($value,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),LOCK_EX);
  if($ok===false) return false;
  if (!@rename($tmp,$file)) { @unlink($tmp);return false; }
  return true;
}
function cfg(): array { return json_read(STORE.'/config.json'); }
function stats(): array { return json_read(STORE.'/analytics.json'); }
function csrf(): string { return $_SESSION['csrf']??=bin2hex(random_bytes(20)); }
function csrf_ok(): bool { return isset($_POST['csrf'])&&hash_equals(csrf(),(string)$_POST['csrf']); }
function logged(): bool {return ($_SESSION['admin']??false)===true;}
function has_admin(): bool {return is_file(STORE.'/auth.json');}
function go(string $url): never {header('Location: '.$url);exit;}
function n($x,$dec=0): string {return number_format((float)$x,(int)$dec,',','.');}
function pct($x,$dec=2): string {return n((float)$x*100,$dec).'%';}
function val(float $v,int $d=4): string {return n($v,$d);}
function proportions(array $pairs): array { $total=array_sum($pairs);return array_map(fn($v)=>$total ? $v/$total*100 : 0,$pairs); }
function main_menu(): array {return [
 'team'=>['icon'=>'users','name'=>'About Me'],
 'overview'=>['icon'=>'layout-dashboard','name'=>'Dashboard Utama'],
 'explore'=>['icon'=>'chart-no-axes-combined','name'=>'Eksplorasi Dataset'],
 'model'=>['icon'=>'brain-circuit','name'=>'Evaluasi Model'],
 'predictions'=>['icon'=>'table-2','name'=>'Data & Prediksi'],
 'insights'=>['icon'=>'lightbulb','name'=>'Insight & Kesimpulan'],
 'about'=>['icon'=>'info','name'=>'Tentang Penelitian']
];}
/** Two authors: saved separately to avoid changing research settings or previous data. */
function team_profiles(): array {
  $defaults = [
    ['name'=>'Anggota 1', 'nim'=>'', 'program'=>'', 'role'=>'Anggota Kelompok', 'bio'=>'Perkenalkan, saya salah satu penyusun tugas praktikum Machine Learning dan pengembangan dashboard GraduateIQ.', 'photo'=>''],
    ['name'=>'Anggota 2', 'nim'=>'', 'program'=>'', 'role'=>'Anggota Kelompok', 'bio'=>'Saya berpartisipasi dalam pengerjaan tugas praktikum analisis dan prediksi kelulusan mahasiswa bersama tim.', 'photo'=>'']
  ];
  $saved = json_read(STORE.'/team.json');
  foreach ($defaults as $i => &$profile) {
    if (isset($saved[$i]) && is_array($saved[$i])) {
      foreach (array_keys($profile) as $key) {
        if (isset($saved[$i][$key]) && is_string($saved[$i][$key])) {
          $profile[$key] = $saved[$i][$key];
        }
      }
    }
    if (!preg_match('/^profile_[12]\.(jpg|png|webp)$/', $profile['photo'])) $profile['photo']='';
  }
  unset($profile);
  return $defaults;
}
function team_photo_url(int $member, array $profile): ?string {
  if ($member<1 || $member>2 || empty($profile['photo'])) return null;
  $file=STORE.'/'.basename($profile['photo']);
  if (!is_file($file)) return null;
  return 'photo.php?member='.$member.'&v='.(int)filemtime($file);
}
function icon(string $name,int $size=19): string {
  $paths=[
  'layout-dashboard'=>'<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>',
  'chart-no-axes-combined'=>'<path d="M3 17 9 11l4 4 8-8"/><path d="M3 3v18h18"/><path d="M17 7h4v4"/>',
  'brain-circuit'=>'<path d="M12 18V5a3 3 0 0 0-5.8-1"/><path d="M12 5a3 3 0 0 1 5.8-1"/><path d="M7 9a4 4 0 0 0-3 7"/><path d="M17 9a4 4 0 0 1 3 7"/><path d="M6 16a4 4 0 0 0 6 4"/><path d="M18 16a4 4 0 0 1-6 4"/><path d="M8 7v3H5"/><path d="M16 7v3h3"/><path d="M12 12H9v3"/><path d="M12 12h3v3"/>',
  'table-2'=>'<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 3v18"/>',
  'lightbulb'=>'<path d="M9 18h6m-5 4h4m-5-7a7 7 0 1 1 6 0c-.5.5-1 1.5-1 2H10c0-.5-.5-1.5-1-2Z"/>',
  'info'=>'<circle cx="12" cy="12" r="10"/><path d="M12 11v5M12 8h.01"/>',
  'graduation-cap'=>'<path d="m2 10 10-5 10 5-10 5-10-5Z"/><path d="M6 12.5V17c4 3 8 3 12 0v-4.5"/><path d="M22 10v6"/>',
  'shield-check'=>'<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
  'download'=>'<path d="M12 3v12m-4-4 4 4 4-4M4 17v3h16v-3"/>',
  'settings'=>'<path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1"/><circle cx="12" cy="12" r="4"/>',
  'alert-triangle'=>'<path d="m10.3 3.7-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.3l-8-14a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 4h.01"/>',
  'layers'=>'<path d="m12 2-9 5 9 5 9-5-9-5ZM3 12l9 5 9-5M3 17l9 5 9-5"/>',
  'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
  'user-round'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
  'users'=>'<circle cx="9" cy="8" r="4"/><path d="M2 21v-3a7 7 0 0 1 14 0v3"/><path d="M16 4a4 4 0 0 1 0 8m2 5a5 5 0 0 1 4 5"/>',
  'target'=>'<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
  'database'=>'<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 4 18 4 18 0V5M3 12c0 4 18 4 18 0"/>',
  'activity'=>'<path d="M3 12h4l3-7 4 14 3-7h4"/>',
  'arrow-up-right'=>'<path d="M7 17 17 7M8 7h9v9"/>',
  'chevron-down'=>'<path d="m6 9 6 6 6-6"/>',
  'check-circle'=>'<circle cx="12" cy="12" r="10"/><path d="m7 12 3 3 7-7"/>',
  'menu'=>'<path d="M4 7h16M4 12h16M4 17h16"/>',
  'x'=>'<path d="M18 6 6 18M6 6l12 12"/>',
  'search'=>'<circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/>',
  'file-text'=>'<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h8"/>',
  'lock'=>'<rect x="4" y="10" width="16" height="12" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/>',
  'upload'=>'<path d="M12 16V3m-5 5 5-5 5 5M4 17v4h16v-4"/>',
  'edit'=>'<path d="M12 20h9M4 16l12-12 4 4-12 12H4Z"/>',
  'sparkles'=>'<path d="m12 3 1.7 5.3L19 10l-5.3 1.7L12 17l-1.7-5.3L5 10l5.3-1.7ZM4 17l1 2 2 1-2 1-1 2-1-2-2-1 2-1Z"/>',
  'log-out'=>'<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
  ];
  return '<svg class="ic" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$name]??$paths['info']).'</svg>';
}
function percent_class(int $count,int $total): string {return $total>0 ? n($count/$total*100,2).'%' : '0,00%';}
function storage_path(string $name): string {return STORE.'/'.$name;}
function safe_redirect_page(string $default='overview'): string {return in_array($_GET['page']??'',array_keys(main_menu()),true)?$_GET['page']:$default;}
function csv_rows(string $file,array $filters=[],int $page=1,int $per=16): array {
  $entries=[];$matching=0;$header=[];
  if (!is_file($file)) return ['rows'=>[],'count'=>0,'headers'=>[],'page'=>1,'per'=>$per];
  $fp=@fopen($file,'rb'); if(!$fp)return ['rows'=>[],'count'=>0,'headers'=>[],'page'=>1,'per'=>$per];
  $header=fgetcsv($fp, 0, ',', '"', '') ?:[]; if(isset($header[0]))$header[0]=preg_replace('/^\xEF\xBB\xBF/','',$header[0]);
  $page=max(1,$page); $start=($page-1)*$per; $index=0; $wantedLabel=(string)($filters['label']??'');$search=strtolower(trim((string)($filters['q']??'')));
  while(($row=fgetcsv($fp, 0, ',', '"', ''))!==false){
    if(count($row)<2)continue;$index++; $assoc=array_combine($header,array_pad(array_slice($row,0,count($header)),count($header),''));if(!$assoc)continue;
    if($wantedLabel!=='' && (string)($assoc['Status Kelulusan']??$assoc['actual']??'')!==$wantedLabel)continue;
    if($search!==''){
      $line=strtolower(implode(' ',array_values($assoc)));
      if(strpos($line,$search)===false && strpos((string)$index,$search)===false)continue;
    }
    if($matching >= $start && count($entries)<$per) {$assoc['_row']=$index;$entries[]=$assoc;}
    $matching++;
  }
  fclose($fp);
  return ['rows'=>$entries,'count'=>$matching,'headers'=>$header,'page'=>$page,'per'=>$per];
}
function recalc_analytics(string $file): ?array {
  $fp=@fopen($file,'rb');if(!$fp)return null;
  $headers=fgetcsv($fp, 0, ',', '"', '') ?:[];if(isset($headers[0]))$headers[0]=preg_replace('/^\xEF\xBB\xBF/','',$headers[0]);
  $needed=['IPK','Mata Kuliah Tidak Lulus','Jumlah Cuti Akademik','Pekerjaan Sambil Kuliah','Jumlah Semester','Status Kelulusan','IPS Rata-rata','IPS Semester Akhir','IPS Tren','Kategori Kehadiran'];
  if(count(array_diff($needed,$headers))){fclose($fp);return null;}
  $out=['total'=>0,'columns'=>count($headers),'missing'=>0,'duplicates'=>null,'classes'=>['0'=>0,'1'=>0], 'attendance'=>[],'employment'=>[], 'ipk_bins'=>[],'ipk_mean'=>0,'ipk_min'=>999,'ipk_max'=>0,'ipk_by_class'=>[], 'semester_mean'=>0,'ips_mean'=>0,'ips_final_mean'=>0,'trend_mean'=>0,'cross'=>[],'numeric_correlations'=>[], 'source_file'=>'dataset_kelulusan_mahasiswa.csv','created_at'=>date('Y-m-d')];
  $edges=[2,2.25,2.5,2.75,3,3.25,3.5,3.75,4.0001];$binLabels=[];
  for($i=0;$i<count($edges)-1;$i++){$key=number_format($edges[$i],2,'.','').'–'.number_format($edges[$i+1],2,'.','');$binLabels[]=$key;$out['ipk_bins'][$key]=0;}
  $sums=['ipk'=>0,'sem'=>0,'ips'=>0,'ipsf'=>0,'trend'=>0];$subSums=['0'=>0,'1'=>0];
  $subCols=['Kategori Kehadiran','Pekerjaan Sambil Kuliah','Jumlah Cuti Akademik','Jumlah Semester','Mata Kuliah Tidak Lulus'];
  while(($values=fgetcsv($fp, 0, ',', '"', ''))!==false){
    if(count($values)<count($headers))continue;$row=array_combine($headers,array_slice($values,0,count($headers)));
    $label=(string)$row['Status Kelulusan'];if($label!=='0' && $label!=='1')continue;
    $out['total']++;$out['classes'][$label]++;
    $out['missing']+=count(array_filter($row,fn($x)=>trim((string)$x)===''));
    $ipk=(float)$row['IPK'];$sums['ipk']+=$ipk;$subSums[$label]+=$ipk;
    $out['ipk_min']=min($out['ipk_min'],$ipk);$out['ipk_max']=max($out['ipk_max'],$ipk);
    for($i=0;$i<count($binLabels);$i++){if($ipk>=$edges[$i]&&$ipk<$edges[$i+1]){$out['ipk_bins'][$binLabels[$i]]++;break;}}
    $sums['sem']+=(float)$row['Jumlah Semester'];$sums['ips']+=(float)$row['IPS Rata-rata'];$sums['ipsf']+=(float)$row['IPS Semester Akhir'];$sums['trend']+=(float)$row['IPS Tren'];
    foreach($subCols as $col){$v=(string)$row[$col];$out['cross'][$col][$v][$label]=($out['cross'][$col][$v][$label]??0)+1;}
    foreach([['Kategori Kehadiran','attendance'],['Pekerjaan Sambil Kuliah','employment']] as [$col,$key]){ $v=(string)$row[$col]; $out[$key][$v]=($out[$key][$v]??0)+1; }
  }
  fclose($fp);$total=$out['total'];if(!$total)return null;
  foreach(['ipk'=>'ipk_mean','sem'=>'semester_mean','ips'=>'ips_mean','ipsf'=>'ips_final_mean','trend'=>'trend_mean'] as $a=>$b){$out[$b]=round($sums[$a]/$total,4);}
  foreach(['0','1'] as $cl)$out['ipk_by_class'][$cl]=$out['classes'][$cl] ? round($subSums[$cl]/$out['classes'][$cl],4) : 0;
  foreach($out['cross'] as &$cat){ksort($cat,SORT_NATURAL);foreach($cat as &$c){$c=['0'=>(int)($c['0']??0),'1'=>(int)($c['1']??0)];}unset($c);}unset($cat);
  ksort($out['attendance']);ksort($out['employment']);
  return $out;
}
