<?php
require_once __DIR__ . "/../models/Cliente.php";


class ClienteController
{
    private $clienteModel;

    public function __construct($conexion)
    {
        $this->clienteModel = new Cliente($conexion);
    }
    
    public function crear($datos)
    {
        return $this->clienteModel->crear($datos);
    }

    public function buscar($documento)
    {
        return $this->clienteModel->obtenerPorDocumento($documento);
    }

    public function editar($datos)
    {
        return $this->clienteModel->actualizar($datos);
    }

    public function eliminar($documento)
    {
        return $this->clienteModel->eliminar($documento);
    }

    public function obtenerTodos()
    {
        return $this->clienteModel->obtenerTodos();
    }

    public function obtenerTiposDocumento()
    {
        return $this->clienteModel->obtenerTiposDocumento();
    }

    public function obtenerDepartamentos()
    {
        return $this->clienteModel->obtenerDepartamentos();
    }

    public function obtenerCiudades()
    {
        return $this->clienteModel->obtenerCiudades();
    }

    public function obtenerSexos()
    {
        return $this->clienteModel->obtenerSexos();
    }

}
