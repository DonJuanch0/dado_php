<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Dasdo</title>
</head>
<body>
    <p>
        <?php
        class automovil{
            public $marca;
            public $modelo;
            public function imprimir(){
                    echo "<p> hola, soy un " . $this -> marca  . " " . $this -> modelo . "</p>";
                }
            }

            class Camion extends automovil{
                public $ejes;
                public function imprimir(){
                    echo "<p> hola, soy un camion de " . $this-> ejes . " ejes (" . $this -> marca  . " " . $this -> modelo . ")</p>";
                }
            }

            $c = new Camion();
            $c -> marca = "volvo";
            $c -> modelo = "FH16";
            $c -> ejes = 4;
            $c -> imprimir();
        ?>
    </p>

    <p>
        <?php
        class fruta{
            public $color;
            public $tamaño;
            public $nombre;

            public function __construct($nombre, $color, $tamaño){
                $this -> nombre = $nombre;
                $this -> color = $color;
                $this -> tamaño = $tamaño;
            }

            public function imprimir(){
                echo "<p> hola, soy una " . $this -> nombre  . "  mi color es " . $this -> color . " y mi tamaño es " . $this -> tamaño . "</p>";
            }
        }
        $a = new fruta("manzana", "rojo", "mediana");
        $b = new fruta("pera", "verde", "pequeña");
        $a -> imprimir();
        $b -> imprimir();
        ?>
    </p>
    <?php

class poker {

    public $caras = array("As", "K", "Q", "J", "7", "8");
    public static $totalTurnos = 0;
    public $valorActual = null;

    public function tira() {

        $numero = rand(0, 5);

        $this->valorActual = $this->caras[$numero];

        self::$totalTurnos++;
    }

    public function nombreFigura() {

        return $this->valorActual;
    }

    public static function getTiradasTotales() {

        return self::$totalTurnos;
    }
}

$dados = array();

for ($i = 0; $i < 5; $i++) {

    $dados[$i] = new poker();
}

echo "<h2>Resultado de los dados</h2>";

for ($i = 0; $i < 5; $i++) {

    $dados[$i]->tira();

    echo "Dado " . ($i + 1) . ": " . $dados[$i]->nombreFigura() . "<br>";
}

echo "<br>Total de tiradas: " . poker::getTiradasTotales();

?>
    </p>
</body>
</html>