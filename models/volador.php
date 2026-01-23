<?php
class CriaturaVoladora extends Criatura {
    private $envergadura;

    public function __construct($nombre, $especie, $peligrosidad, $salud, $envergadura) {
        parent::__construct($nombre, $especie, $peligrosidad, $salud);
        $this->envergadura = $envergadura;
    }

    public function hacerSonido() {
        return "¡Screee!";
    }

    public function getExtra() {
        return "Envergadura: {$this->envergadura} m";
    }
}
