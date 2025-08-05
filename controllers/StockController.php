<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../config/database.php";
require_once "../models/Stock.php";

class StockController
{
    private $stockModel;

    public function __construct($conexion)
    {
        $this->stockModel = new Stock($conexion);
    }

    public function buscarPorReferencia($referencia)
    {
        return $this->stockModel->obtenerPorReferencia($referencia);
    }

    public function actualizarStock($referencia, $stock)
    {
        $resultado = $this->stockModel->actualizarStock($referencia, $stock);
        return [
            'success' => $resultado,
            'mensaje' => $resultado ? 'Stock actualizado con éxito' : 'No se pudo actualizar el stock'
        ];
    }

    public function obtenerTodos()
    {
        return $this->stockModel->obtenerTodos();
    }
}
