<?php
interface interface {
    public function agregar($objeto);
    public function listar();
    public function obtener($id);
    public function actualizar($id, $datos);
    public function eliminar($id);
}
