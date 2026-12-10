<?php
require_once __DIR__.'/../config.php';
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect($url){ header('Location: '.$url); exit; }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(){ if(!hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){ http_response_code(419); exit('Invalid request token. Please go back and try again.'); } }
function user(){ return $_SESSION['user']??null; }
function require_login(){ if(!user()) redirect('index.php'); }
function require_role($roles){ require_login(); if(!in_array(user()['role'], (array)$roles, true)){ http_response_code(403); exit('Access denied.'); } }
function flash($msg,$type='success'){ $_SESSION['flash']=['msg'=>$msg,'type'=>$type]; }
function show_flash(){ if(!empty($_SESSION['flash'])){ $f=$_SESSION['flash']; echo '<div class="alert alert-'.e($f['type']).' alert-dismissible fade show">'.e($f['msg']).'<button class="btn-close" data-bs-dismiss="alert"></button></div>'; unset($_SESSION['flash']); } }
function notify_user($pdo,$uid,$title,$message,$link='dashboard.php'){ $s=$pdo->prepare('INSERT INTO notifications(user_id,title,message,link) VALUES(?,?,?,?)'); $s->execute([$uid,$title,$message,$link]); }
function log_update($pdo,$cid,$uid,$status,$note){ $s=$pdo->prepare('INSERT INTO complaint_updates(complaint_id,updated_by,status,note) VALUES(?,?,?,?)'); $s->execute([$cid,$uid,$status,$note]); }
function badge_class($status){ return ['Submitted'=>'primary','Under Review'=>'info','Assigned'=>'warning','In Progress'=>'warning','Resolved'=>'success','Rejected'=>'danger','Reopened'=>'secondary'][$status]??'secondary'; }
function category_suggest($text){ $t=strtolower($text); $map=['IT & Technology'=>['wifi','internet','projector','computer','lab','software','network'],'Infrastructure'=>['classroom','building','bench','fan','light','desk','lift'],'Library'=>['book','library','reading','journal'],'Examination'=>['exam','hall ticket','result','marks','paper'],'Fees & Accounts'=>['fee','fees','payment','scholarship'],'Cleanliness'=>['clean','toilet','washroom','garbage','water']]; foreach($map as $cat=>$words){foreach($words as $w){if(str_contains($t,$w)) return $cat;}} return 'General'; }
