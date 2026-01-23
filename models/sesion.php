<?php
class GestorSesion implements CRUDinterface {

    public function __construct() {
        if (!isset($_SESSION['criaturas'])) {
            $_SESSION['criaturas'] = [];
        }
    }

    public function agregar($criatura) {
        $_SESSION['criaturas'][] = $criatura;
    }

    public function listar() {
        return $_SESSION['criaturas'];
    }

    public function obtener($id) {
        return $_SESSION['criaturas'][$id];
    }

    public function actualizar($id, $datos) {
        $_SESSION['criaturas'][$id]->setSalud($datos['salud']);
    }

    public function eliminar($id) {
        unset($_SESSION['criaturas'][$id]);
    }
}
