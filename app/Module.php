<?php
abstract class Module {
    protected PDO $db;
    public function __construct(){
        $this->db = Database::conn();
    }
}
