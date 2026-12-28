<?php

$a = date_create("2022-01-01");
$b = date_create("2022-04-10");

$diff = date_diff($a, $b);

echo date_interval_format($diff, "Total number of days: %a.");
echo "<br>";

echo date_interval_format($diff, "Total number of days: %R%a.");
echo "<br>";

echo date_interval_format($diff, "Month: %m, days: %d");

?>