<?php
class criaturaController{
    public function guardar(){
        $tipo=$_POST['tipo']
        if ($tipo=="voladora"){
            $c=new voladora($_POST['n'],$_POST['e'],$_POST['p']$_POST['s'],$_POST['extra']);     
        }
        $datoActuales= json_decode(file_get_contents('datos.json'),true)??[];
        $datosActuales[]=(array)$c;
        file_put_contents('datos.json',json_encode($datosActuales));
        echo "<script>alert ('la criatura dice:",$c->hacerSonido()."'); window.location='index.php';</script>";
    }
}