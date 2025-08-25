<?php

function conectarDB() : mysqli {
    $db = new mysqli('localhost', 'root', '', 'bienesraices_crud');

    if(!$db){
        echo "Conexion incompleta";
        exit;
    }
    return $db;
}