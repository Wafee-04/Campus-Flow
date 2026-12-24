<?php
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax']);
session_start();
require __DIR__.'/../app/config/database.php'; require __DIR__.'/../app/helpers.php';
require __DIR__.'/../app/models/User.php'; require __DIR__.'/../app/models/Complaint.php'; require __DIR__.'/../app/models/Task.php';
$users=new User($pdo);$complaints=new Complaint($pdo);$tasksModel=new Task($pdo);
$page=$_GET['page']??(isset($_SESSION['user_id'])?'dashboard':'login');
if($page==='logout'){$_SESSION=[];session_destroy();header('Location: ?page=login');exit;}
if($page==='login'){
 $error='';
 if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']??'');$pass=$_POST['password']??'';
  if(!valid_csrf($_POST['csrf']??null))$error='Session expired. Reload and try again.';
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)||$pass==='')$error='Enter a valid email and password.';
  else{$u=$users->byEmail($email);if($u&&password_verify($pass,$u['password'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];$_SESSION['user_name']=$u['full_name'];$_SESSION['role']=$u['role'];header('Location: ?page=dashboard');exit;} $error='Incorrect email or password.';}
 }
 require __DIR__.'/../app/views/login.php';exit;
}
login_required();
if(($_SESSION['role']??'')!=='maintenance'){http_response_code(403);exit('Access denied');}
if($page==='dashboard'){$counts=$complaints->counts();$latest=$complaints->latest();$myTasks=$tasksModel->forUser((int)$_SESSION['user_id']);require __DIR__.'/../app/views/dashboard.php';}
elseif($page==='complaints'){$rows=$complaints->search();require __DIR__.'/../app/views/complaints.php';}
elseif($page==='details'){$item=$complaints->find((int)($_GET['id']??0));if(!$item){http_response_code(404);exit('Complaint not found');}require __DIR__.'/../app/views/details.php';}
elseif($page==='tasks'){$rows=$tasksModel->forUser((int)$_SESSION['user_id']);require __DIR__.'/../app/views/tasks.php';}
else{http_response_code(404);echo 'Page not found';}
