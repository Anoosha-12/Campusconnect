<?php
session_start();
require_once __DIR__ . '/../config/database.php';
const STATUSES = ['Pending','In Progress','Resolved'];
const CATEGORIES = ['LMS Access','Password Reset','Registration','Technical Issue','Other'];
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p=''){ return BASE_URL.'/'.ltrim($p,'/'); }
function redirect($p){ header('Location: '.url($p)); exit; }
function user(){ return $_SESSION['user'] ?? null; }
function require_login($role=null){
    if(!user()) redirect('login.php');
    if($role && user()['role']!==$role){ http_response_code(403); exit('Access denied.'); }
}
function csrf_field(){ $_SESSION['csrf']=$_SESSION['csrf']??bin2hex(random_bytes(16)); return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">'; }
function csrf_check(){ if(!hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){ http_response_code(400); exit('Invalid form token. Go back and try again.'); } }
function badge($s){ $c=['Pending'=>'warning text-dark','In Progress'=>'info text-dark','Resolved'=>'success'][$s]??'secondary'; return "<span class='badge text-bg-$c'>".e($s)."</span>"; }
function flash($m=null){ if($m){ $_SESSION['flash']=$m; return; } $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
