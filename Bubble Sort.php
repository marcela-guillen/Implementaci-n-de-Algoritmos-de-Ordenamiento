<!-- Problema de Ordenar Lista con Bubble Sort:
Escribe un programa que ordene una lista de números de forma descendente utilizando el algoritmo Bubble Sort. La lista
puede contener duplicados y valores negativos. Asegúrate de manejar estos casos y muestra la lista antes y después de
aplicar el algoritmo. -->

<?php
//define una lista de numeros
$lista = [3, -1, 4, 2, 8, 5, -2, 8];

// muestra la lista original
echo "Lista original:\n";
print_r($lista);

// se implement Bubble Sort
$n = count($lista); 

for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        
       
        if ($lista[$j] < $lista[$j + 1]) {
            $temp = $lista[$j];
            $lista[$j] = $lista[$j + 1];
            $lista[$j + 1] = $temp;
        }
    }
}

echo "\nLista ordenada (descendente):\n";
print_r($lista);
?>