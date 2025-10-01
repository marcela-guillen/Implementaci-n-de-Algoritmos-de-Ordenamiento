<!-- Problema de Ordenar Lista con Merge Sort:
Implementa una función que ordene una lista de palabras alfabéticamente utilizando el algoritmo Merge Sort. Muestra la
lista antes y después de aplicar el algoritmo. -->

<?php
$palabras = ["perro", "gato", "elefante", "zorro", "avestruz", "oso", "león", "gato"];

echo "Lista original:\n";
print_r($palabras);

function mergeSort($arr) {
    if (count($arr) <= 1) return $arr;

    $mid = intdiv(count($arr), 2);
    $left = mergeSort(array_slice($arr, 0, $mid));
    $right = mergeSort(array_slice($arr, $mid));

    return merge($left, $right);
}

function merge($left, $right) {
    $res = [];
    while ($left && $right) {
        $res[] = (strcmp($left[0], $right[0]) <= 0) ? array_shift($left) : array_shift($right);
    }
    return array_merge($res, $left, $right);
}

$ordenado = mergeSort($palabras);

echo "\nLista ordenada:\n";
print_r($ordenado);
?>
