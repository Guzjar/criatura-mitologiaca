<?php
abstract class Criatura {

    protected $nombre;
    protected $especie;
    protected $peligrosidad;
    protected $salud;

    public function __construct($nombre, $especie, $peligrosidad, $salud) {
        $this->validarPeligrosidad($peligrosidad);
        $this->nombre = $nombre;
        $this->especie = $especie;
        $this->peligrosidad = $peligrosidad;
        $this->salud = $salud;
    }

    public function validarPeligrosidad($nivel) {
        if ($nivel > 10) {
            throw new Exception("Nivel de peligrosidad no válido");
        }
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getPeligrosidad() {
        return $this->peligrosidad;
    }

    public function getSalud() {
        return $this->salud;
    }

    public function setSalud($salud) {
        $this->salud = $salud;
    }

    abstract public function hacerSonido();
}
