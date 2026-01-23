<?php
 abstract class criatura {
    public $nombre,$especie,$nivelDePeligro,$estadoDeSalud,$tipo;
    public function __construct($nombre,$especie,$nivelDePeligro,$estadoDeSalud,$tipo){
        if ($p > 10)throw new exception("peligro maximo es 10");
        $this->nombre=$nombre;
        $this->especie=$especie;
        $this->nivelDePeligro=$nivelDePeligro;
        $this->estadoDeSalud=$estadoDeSalud;
        $this->tipo=$tipo;

    }
    abstract public function hacerSonido();
}
