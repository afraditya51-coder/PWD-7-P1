<?php
require_once __DIR__ . "/../model/database.php";

class User
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function findByUsername($username)
    {
        return $this->db->run("SELECT * FROM users WHERE username = ?", [$username])->get_result()->fetch_assoc();
    }

    // password disimpan dalam bentuk hash, bukan teks asli
    function create($name, $username, $password)
    {
        $this->db->run("INSERT INTO users (name, username, password) VALUES (?,?,?)", [$name, $username, password_hash($password, PASSWORD_DEFAULT)]);
    }
}
