<?php
$fizzCount = 0;

for ($i = 1; $i <= 30; $i++) {

if ($i % 3 == 0 && $i % 5 == 0) {
$result = "FizzBuzz";
} elseif ($i % 3 == 0) {
$result = "Fizz";
$fizzCount++;
} elseif ($i % 5 == 0) {
$result = "Buzz";
} else {
$result = $i;
}

if ($i % 2 == 0) {
$even = "чётное";
} else {
$even = "нечётное";
}

echo "$i: $result ($even)<br>";
}

echo "<br>Количество Fizz: $fizzCount";
?>
