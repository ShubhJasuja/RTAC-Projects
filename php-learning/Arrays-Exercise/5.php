<?php

$a = array("abcd", "abc", "de", "hjjj", "g", "wer");

$lengths = array_map("strlen", $a);

echo "The shortest array length is " . min($lengths);
echo "<br>";
echo "The longest array length is " . max($lengths);

?>