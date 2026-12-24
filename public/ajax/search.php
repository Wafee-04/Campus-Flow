<?php
session_start();header('Content-Type: application/json');
if(empty($_SESSION['user_id'])||($_SESSION['role']??'')!=='maintenance'){http_response_code(401);echo json_encode(['error'=>'Login required']);exit;}
require __DIR__.'/../../app/config/database.php';require __DIR__.'/../../app/models/Complaint.php';
$q=trim($_GET['q']??'');$st=$_GET['status']??'';$pr=$_GET['priority']??'';
if(!in_array($st,['','Pending','In Progress','Resolved'],true)||!in_array($pr,['','Low','Medium','High'],true)){http_response_code(422);echo json_encode(['error'=>'Invalid filter']);exit;}
echo json_encode((new Complaint($pdo))->search($q,$st,$pr));
