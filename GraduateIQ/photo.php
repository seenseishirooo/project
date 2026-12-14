<?php
/** Private team photo endpoint: image data served as images, never executable PHP. */
require __DIR__.'/lib.php';
$member=filter_input(INPUT_GET, 'member', FILTER_VALIDATE_INT);
if (!in_array($member,[1,2],true)) {http_response_code(404);exit;}
$team=team_profiles();
$name=$team[$member-1]['photo'];
if (!preg_match('/^profile_[12]\.(jpg|png|webp)$/', $name) || !str_starts_with($name,'profile_'.$member.'.')) {http_response_code(404);exit;}
$file=STORE.'/'.$name;
if (!is_file($file)) {http_response_code(404);exit;}
$types=['jpg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
$ext=pathinfo($name,PATHINFO_EXTENSION);
header('Content-Type: '.$types[$ext]);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=300');
header('Content-Length: '.filesize($file));
readfile($file);
