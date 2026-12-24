<?php
session_start();header('Content-Type: application/json');
if(empty($_SESSION['user_id'])||($_SESSION['role']??'')!=='maintenance'){http_response_code(401);echo json_encode(['success'=>false,'message'=>'Login required']);exit;}
require __DIR__.'/../../app/helpers.php';
$data=json_decode(file_get_contents('php://input'),true)??[];
if(!valid_csrf($data['csrf']??null)){http_response_code(403);echo json_encode(['success'=>false,'message'=>'Invalid token; refresh page']);exit;}
$id=filter_var($data['id']??null,FILTER_VALIDATE_INT);$status=$data['status']??'';
if(!$id||!in_array($status,['Assigned','In Progress','Completed'],true)){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Invalid task data']);exit;}
require __DIR__.'/../../app/config/database.php';require __DIR__.'/../../app/models/Task.php';
$ok=(new Task($pdo))->update($id,(int)$_SESSION['user_id'],$status);
if(!$ok){http_response_code(404);echo json_encode(['success'=>false,'message'=>'Task not found']);exit;}
echo json_encode(['success'=>true,'message'=>'Task updated']);
