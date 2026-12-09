<?php
require_once __DIR__ . "/../controller/book.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new Book())->delete((int) ($_POST['id'] ?? 0));
}
header("Location: ../index.php");
exit;
