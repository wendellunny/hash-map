<?php

require_once './vendor/autoload.php';

use App\HashMap;

$notas = new HashMap();
$notas->put('primeiro_bimestre', 12.5);
$notas->put('segundo_bimestre', 25);
$notas->put('terceiro_bimestre', 22);
$notas->put('quarto_bimestre', 23);

$joao = new HashMap();
$joao->put('name', 'João');
$joao->put('serie', 'primeiro ano');
$joao->put('notas', $notas);

print_r($joao->get('name'));
echo PHP_EOL;
print_r($joao->get('serie'));
echo PHP_EOL;
print_r($joao->get('notas')->get('primeiro_bimestre'));
