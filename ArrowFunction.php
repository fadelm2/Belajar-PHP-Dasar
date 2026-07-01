<?php

$firstName = "Fadel";
$lastName = "Muhammad";

$anonymousFunction = function () use ($firstName, $lastName): string {
    return "Hello {$firstName} {$lastName}" . PHP_EOL;
};

$arrowFunction = fn() => "Hello $firstName $lastName" . PHP_EOL;

echo $anonymousFunction();
echo $arrowFunction();


$firstName = "Fadel";
$lastName = "Muhammad AM";

$anonymousFunction = fn (): string =>
    "Hello {$firstName} {$lastName}" . PHP_EOL;

echo $anonymousFunction();


$sum = fn(int $a, int $b): int => $a + $b;

echo $sum(10, 20);