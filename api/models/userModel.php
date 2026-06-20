<?php
require_once './api/models/model.php';

class UserModel extends Model {

   public function getAll() {
      $query = $this->db->prepare('SELECT * FROM usuarios');
      $query->execute();
      $users = $query->fetchAll(PDO::FETCH_OBJ);

      return $users;
   }

   public function get($id) {
      $query = $this->db->prepare('SELECT * FROM usuarios WHERE id = ?');
      $query->execute([$id]);

      return $query->fetch(PDO::FETCH_OBJ);
   }

   public function getByEmail($email) {
      $query = $this->db->prepare('SELECT * FROM usuarios WHERE email = ?');
      $query->execute([$email]);

      return $query->fetch(PDO::FETCH_OBJ);
   }
}