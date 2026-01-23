<?php
class Terrestre extends Criatura {
    private $terreno;

    public function __construct($nombre, $especie, $peligrosidad, $salud, $terreno) {
        parent::__construct($nombre, $especie, $peligrosidad, $salud);
        $this->terreno = $terreno;
    }

    public function hacerSonido() {
        return "¡Grrr!";
    }

    public function getExtra() {
        return "Terreno: {$this->terreno}";
    }
}
