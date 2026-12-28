<?php

$a = "2011-01-01";

echo "Original date: " . $a;
echo "<br>";

echo "Before 40 days: " . date("Y-m-d", strtotime("-40 days", strtotime($a)));
echo "<br>";

echo "After 40 days: " . date("Y-m-d", strtotime("+40 days", strtotime($a)));

?>