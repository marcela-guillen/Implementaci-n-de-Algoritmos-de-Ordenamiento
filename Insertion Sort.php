<!-- Problema de Ordenar Lista con Insertion Sort:
Crea un script que ordene una lista de nombres en orden alfabético utilizando el algoritmo Insertion Sort. Muestra la
lista antes y después de aplicar el algoritmo. -->

<?php

$nombres = ["Carlos", "Ana", "Pedro", "Luis", "Beatriz", "Zara", "Marta"];

echo "Lista original:\n";
print_r($nombres);

//  Insertion Sort
for ($i = 1; $i < count($nombres); $i++) {
    $actual = $nombres[$i]; 
    $j = $i - 1;

    
    while ($j >= 0 && strcmp($nombres[$j], $actual) > 0) {
        $nombres[$j + 1] = $nombres[$j];
        $j--;
    }

    $nombres[$j + 1] = $actual;
}

echo "\nLista ordenada alfabéticamente:\n";
print_r($nombres);
?>
