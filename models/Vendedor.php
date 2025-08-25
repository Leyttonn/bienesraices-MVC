<?php

namespace Model;

class Vendedor extends ActiveRecord{
    protected static $tabla = 'vendedores';
    protected static $columnas = ['id', 'nombre', 'apellidos', 'telefono'];

    public $id;
    public $nombre;
    public $apellidos;
    public $telefono;


    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;        
        $this->nombre = $args['nombre'] ?? '';        
        $this->apellidos = $args['apellidos'] ?? '';        
        $this->telefono = $args['telefono'] ?? '';     
    }


    public function validar() {
        if(!$this->nombre){
            self::$errores[] = 'El Nombre es obligatorio';
        }
        if(!$this->apellidos){
            self::$errores[] = 'El Apellido es obligatorio';
        }
        if(!$this->telefono){
            self::$errores[] = 'El Telefono es obligatorio';
        }
        if(!preg_match('/[0-9]{7}/',$this->telefono)){
            self::$errores[] = 'Formato no valido';
        }
        return self::$errores;
    }
}