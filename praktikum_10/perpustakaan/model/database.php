<?php
class Database
{
    protected $mysqli;

    function __construct()
    {
        $this->mysqli = new mysqli('localhost', 'root', '', 'db_perpustakaan');
        $this->mysqli->set_charset('utf8mb4');
    }

    // prepared statement: aman dari SQL injection dan tanda petik
    function run($sql, $params = [])
    {
        $stmt = $this->mysqli->prepare($sql);
        if ($params) {
            $stmt->bind_param(str_repeat('s', count($params)), ...$params);
        }
        $stmt->execute();
        return $stmt;
    }
}
