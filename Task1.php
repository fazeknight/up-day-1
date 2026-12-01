<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Таблица умножения</title>
</head>
<body>

<form method="get">
<select name="n">
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
<option value="6">6</option>
<option value="7">7</option>
<option value="8">8</option>
<option value="9">9</option>
</select>
<button type="submit">Показать</button>
</form>

<?php
if (isset($_GET['n'])) {
$n = (int)$_GET['n'];

echo "<h2>Таблица умножения на $n</h2>";
echo "<table border='1'>";

for ($i = 1; $i <= 10; $i++) {
$res = $n * $i;

if ($res % 2 == 0) {
echo "<tr style='background:#ffe9d2'>";
} else {
echo "<tr>";
}

echo "<td>$n × $i</td>";
echo "<td>$res</td>";
echo "</tr>";
}

echo "</table>";

} else {
echo "Выберите число и нажмите \"Показать\"";
}
?>

</body>
</html>