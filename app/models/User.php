<?php
class User {
 private PDO $db; function __construct(PDO $db){$this->db=$db;}
 function byEmail(string $email):?array{
  $s=$this->db->prepare('SELECT * FROM users WHERE email=? LIMIT 1');$s->execute([$email]);return $s->fetch()?:null;
 }
}
