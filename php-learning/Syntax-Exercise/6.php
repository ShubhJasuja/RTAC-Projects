<?php

$a = array(2, 3, 4, 2, 4, 2);

$count = 0;

for ($i = 0; $i < count($a); $i++) {

    if ($a[$i] == 2) {
        $count++;
    }

}

echo "Number of occurrences: " . $count;

?>