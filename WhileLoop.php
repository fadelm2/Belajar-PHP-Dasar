<?php

$counter = 1;
while ($counter <= 5) {
    echo "Ini adalah for while ke-$counter ".PHP_EOL;
    $counter++;
}


echo "\n";

$counter = 1;
    while($counter <= 10) :
        echo "Ini adalah for while ke-$counter ".PHP_EOL;
$counter++;
endwhile;