<?php

trait Calculator{
    public function sum($a, $b) {
  return $a + $b;
}

public function sub($a, $b) {
  return $a - $b;
}

public function mul($a, $b) {
  return $a * $b;
}

public function div($a, $b) {
  return $a / $b;
}

public function sqr($a){
  return sqrt($a);
}
}

class Rettangolo {
    use Calculator;

    public $base;
    public $altezza;

    public function __construct($base, $altezza){
        $this->base = $base;
        $this->altezza = $altezza;
    }

    public function area(){
        return $this->mul($this->base, $this->altezza);
    }

    public function perimetro(){
        return $this->mul(2, $this->sum($this->base, $this->altezza));
    }

    public function diagonale(){
        return $this->sqr($this->sum($this->sqr($this->base), $this->sqr($this->altezza)));
    }
}

$rettangolo = new Rettangolo(3, 4);
echo $rettangolo->area() . "\n";
echo $rettangolo->perimetro() . "\n";
echo $rettangolo->diagonale() . "\n";