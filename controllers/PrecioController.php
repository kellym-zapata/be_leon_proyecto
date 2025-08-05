<?php
require_once __DIR__ . '/../models/Precio.php';

class PrecioController
{
    private $precioModel;

    public function __construct($conexion)
    {
        $this->precioModel = new Precio($conexion);
    }

    public function buscarPorReferencia($referencia)
    {
        return $this->precioModel->obtenerPorReferencia($referencia);
    }

    public function actualizarPrecio($referencia, $precio)
    {
        return $this->precioModel->actualizarPrecio($referencia, $precio);
    }

    public function obtenerTodos()
    {
        return $this->precioModel->obtenerTodos();
    }
}
