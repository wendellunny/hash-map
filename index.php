<?php

require_once './vendor/autoload.php';

use App\HashMap;

$notas = new HashMap();
$notas->put('primeiro_bimestre', 12.5);
$notas->put('segundo_bimestre', 25);
$notas->put('terceiro_bimestre', 22);
$notas->put('quarto_bimestre', 23);


print_r($notas->get('terceiro_bimestre'));

