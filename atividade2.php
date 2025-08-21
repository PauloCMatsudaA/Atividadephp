<?php

class Objeto {
    protected float $largura;
    protected float $altura;

    public function __construct(float $largura, float $altura) {
        $this->largura = $largura;
        $this->altura = $altura;
    }

    public function calculaArea(): float {
        return 0.0;
    }
}

class Triangulo extends Objeto {
    public string $tipo;

    public function __construct(float $largura, float $altura, string $tipo) {
        parent::__construct($largura, $altura);
        $this->tipo = $tipo;
    }

    public function calculaArea(): float {
        return ($this->largura * $this->altura) / 2;
    }
}

class Retangulo extends Objeto {
    public function __construct(float $largura, float $altura) {
        parent::__construct($largura, $altura);
    }

    public function calculaArea(): float {
        return $this->largura * $this->altura;
    }

    public function ehQuadrado(): bool {
        return $this->largura === $this->altura;
    }
}



$triangulo = new Triangulo(10, 5, "isósceles");
echo "Area do triangulo ({$triangulo->tipo}): " . $triangulo->calculaArea() . " unidades quadradas.\n";

$retangulo = new Retangulo(8, 6);
echo "Area do retangulo: " . $retangulo->calculaArea() . " unidades quadradas.\n";
echo "Este retangulo é um quadrado? " . ($retangulo->ehQuadrado() ? "Sim" : "Não") . ".\n";

$quadrado = new Retangulo(7, 7);
echo "Area do quadrado: " . $quadrado->calculaArea() . " unidades quadradas.\n";
echo "Este quadrado é um quadrado? " . ($quadrado->ehQuadrado() ? "Sim" : "Não") . ".\n";

?>