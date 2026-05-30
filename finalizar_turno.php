<?php
require("vendor/autoload.php");

DB::$user     = 'root';
DB::$password = 'root';
DB::$dbName   = 'sistema_turnos';
DB::$host     = 'localhost';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    DB::update('turno', [
        'fk_estado' => 3
    ], "id=%i", $id);
}

header("Location: index.php#panel");
exit();