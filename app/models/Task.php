<?php
class Task {
 private PDO $db; function __construct(PDO $db){$this->db=$db;}
 function forUser(int $uid):array{
  $s=$this->db->prepare('SELECT t.*,c.complaint_code,c.title,c.location,c.priority FROM tasks t JOIN complaints c ON c.id=t.complaint_id WHERE t.assigned_to=? ORDER BY t.due_date');
  $s->execute([$uid]);return $s->fetchAll();
 }
 function update(int $id,int $uid,string $status):bool{
  $s=$this->db->prepare('UPDATE tasks SET status=? WHERE id=? AND assigned_to=?');$s->execute([$status,$id,$uid]);
  if($s->rowCount()===0){$c=$this->db->prepare('SELECT id FROM tasks WHERE id=? AND assigned_to=?');$c->execute([$id,$uid]);if(!$c->fetch())return false;}
  $cs=$status==='Completed'?'Resolved':($status==='In Progress'?'In Progress':'Pending');
  $u=$this->db->prepare('UPDATE complaints c JOIN tasks t ON t.complaint_id=c.id SET c.status=? WHERE t.id=? AND t.assigned_to=?');
  $u->execute([$cs,$id,$uid]);return true;
 }
}
