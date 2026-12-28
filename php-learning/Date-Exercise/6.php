<?php

$a = date_create("2022-03-15");
$b = date_create("2022-12-12");

$diff = date_diff($a, $b);

echo date_interval_format($diff, "%R%a days");

?>