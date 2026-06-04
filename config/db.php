<?php

class Database {
    public static function connect(){
        // Configuración para Laragon por defecto
        $host = 'localhost';
        $user = 'root';
        $pass = ''; 
        $db   = 'tienda_master';

        // Conexión
        $db = new mysqli($host, $user, $pass, $db);
        
        // Verificar errores y setear codificación a UTF8 (importante para tildes/ñ)
        $db->query("SET NAMES 'utf8'");

        return $db;
    }
}