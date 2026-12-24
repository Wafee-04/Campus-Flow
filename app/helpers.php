<?php
function e($v){ return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function csrf(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function valid_csrf($v){ return is_string($v)&&isset($_SESSION['csrf'])&&hash_equals($_SESSION['csrf'],$v); }
function login_required(){ if(empty($_SESSION['user_id'])){header('Location: ?page=login');exit;} }
