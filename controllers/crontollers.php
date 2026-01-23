<?php
class CriaturaController {
    private $gestor;

    public function __construct(CRUDinterface $gestor) {
        $this->gestor = $gestor;
    }

    public function listar() {
        $criaturas = $this->gestor->listar();
        include "views/lista.php";
    }

    public function crear($data) {
        switch ($data['tipo']) {
            case 'voladora':
                $criatura = new CriaturaVoladora(
                    $data['nombre'], $data['especie'], $data['peligro'],
                    $data['salud'], $data['extra']
                );
                break;

            case 'marina':
                $criatura = new CriaturaMarina(
                    $data['nombre'], $data['especie'], $data['peligro'],
                    $data['salud'], $data['extra']
                );
                break;

            case 'terrestre':
                $criatura = new CriaturaTerrestre(
                    $data['nombre'], $data['especie'], $data['peligro'],
                    $data['salud'], $data['extra']
                );
                break;
        }

        $this->gestor->agregar($criatura);
        $_SESSION['mensaje'] = $criatura->hacerSonido();
    }

    public function eliminar($id) {
        $this->gestor->eliminar($id);
    }
}
