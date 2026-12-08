<?php

require(__DIR__ . '/Calculator.php');
require(__DIR__ . '/Rettangolo.php');

$rettangolo = new Rettangolo(3, 4);

echo 'Area: ' . $rettangolo->area() . PHP_EOL;
echo 'Perimetro: ' . $rettangolo->perimetro() . PHP_EOL;
echo 'Diagonale: ' . $rettangolo->diagonale() . PHP_EOL;
