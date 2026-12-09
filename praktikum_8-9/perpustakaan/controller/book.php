<?php
require_once __DIR__ . "/../model/database.php";

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

class Book
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function getAll()
    {
        return $this->db->run("SELECT * FROM books ORDER BY id")->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function getById($id)
    {
        return $this->db->run("SELECT * FROM books WHERE id = ?", [$id])->get_result()->fetch_assoc();
    }

    // $d berurutan: title, author, genre, stock, description, cover
    function add($d)
    {
        $this->db->run("INSERT INTO books (title, author, genre, stock, description, cover) VALUES (?,?,?,?,?,?)", array_values($d));
    }

    function update($id, $d)
    {
        $this->db->run("UPDATE books SET title=?, author=?, genre=?, stock=?, description=?, cover=? WHERE id=?", [...array_values($d), $id]);
    }

    function delete($id)
    {
        $this->db->run("DELETE FROM books WHERE id = ?", [$id]);
    }
}
