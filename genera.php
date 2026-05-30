<?php
error_reporting(0);
require("vendor/autoload.php");

DB::$user     = 'root';
DB::$password = 'root';
DB::$dbName   = 'sistema_turnos';
DB::$host     = 'localhost';

header('Content-Type: application/json');

if (!empty($_POST['id_tipo']) && !empty($_POST['nombre'])) {
    $id_tipo = (int)$_POST['id_tipo'];
    $nombre  = trim($_POST['nombre']);

    try {
        DB::startTransaction();

        $tipo     = DB::queryFirstRow("SELECT digito FROM tipo_modulo WHERE id=%i", $id_tipo);
        $contador = DB::queryFirstRow("SELECT ultimo_turno FROM contador WHERE fk_tipo_modulo=%i", $id_tipo);
        $nuevo    = (!$contador) ? 1 : $contador['ultimo_turno'] + 1;

        if (!$contador) {
            DB::insert('contador', [
                'fk_tipo_modulo' => $id_tipo,
                'ultimo_turno'   => 1,
                'fecha'          => DB::sqleval("CURDATE()")
            ]);
        } else {
            DB::update('contador', ['ultimo_turno' => $nuevo], "fk_tipo_modulo=%i", $id_tipo);
        }

        $folio = $tipo['digito'] . str_pad($nuevo, 2, "0", STR_PAD_LEFT);

        DB::insert('turno', [
            'codigo'              => $folio,
            'fk_tipo_modulo'      => $id_tipo,
            'fk_modulo'           => 5,
            'fk_estado'           => 1,
            'fk_usuario'          => 999,
            'fecha_hora_creacion' => DB::sqleval("NOW()"),
            'nombre_cliente'      => $nombre
        ]);

        DB::commit();
        echo json_encode(['success' => true, 'folio' => $folio]);

    } catch (Exception $e) {
        DB::rollback();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }

} else {
    echo json_encode(['success' => false, 'error' => 'Por favor complete todos los campos.']);
}