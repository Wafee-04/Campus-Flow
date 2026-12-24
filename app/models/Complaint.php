<?php
class Complaint {
 private PDO $db; function __construct(PDO $db){$this->db=$db;}
 function counts():array{
  return $this->db->query("SELECT COUNT(*) total,SUM(status='Pending') pending,SUM(status='In Progress') progress,SUM(status='Resolved') resolved FROM complaints")->fetch();
 }
 function latest():array{return $this->db->query('SELECT * FROM complaints ORDER BY created_at DESC LIMIT 6')->fetchAll();}
 function search(string $q='',string $status='',string $priority=''):array{
  $s=$this->db->prepare("SELECT * FROM complaints WHERE
   (:q='' OR complaint_code LIKE :a OR title LIKE :b OR location LIKE :c OR student_name LIKE :d)
   AND (:st='' OR status=:st2) AND (:pr='' OR priority=:pr2) ORDER BY created_at DESC");
  $like='%'.$q.'%';$s->execute(['q'=>$q,'a'=>$like,'b'=>$like,'c'=>$like,'d'=>$like,'st'=>$status,'st2'=>$status,'pr'=>$priority,'pr2'=>$priority]);
  return $s->fetchAll();
 }
 function find(int $id):?array{$s=$this->db->prepare('SELECT * FROM complaints WHERE id=?');$s->execute([$id]);return $s->fetch()?:null;}
}
