<?php
 abstract class criatura {
    public $nombre,$especie,$nivelDePeligro,$estadoDeSalud,$tipo;
    public function __construct($n,$e,$p,$s){
        if ($p > 10)throw new exception("peligro maximo es 10");
        $this->nombre=$n;
        $this->especie=$e;
        $this->nivelDePeligro=$p;
        $this->estadoDeSalud=$s;
    }
    abstract public function hacerSonido();
}
class Voladora extends criatura{
    public $envergadura;
    public function __construct($n,$e,$p,$s,$env){
        parent::__construct($n,$e,$p,$s);
        $this->envergadura= $env;
        $this->tipo="voladora";
    }
    public function hacerSonido(){return "¡screee!";}
}
class marina extends criatura{
    public $profundidaMaxima;
    public $tipo='marina';
}
class terrestre extends criatura{
    public $tipoDeTerreno;
    public $tipo='terrestre';
}