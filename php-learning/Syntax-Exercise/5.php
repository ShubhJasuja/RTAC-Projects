<?php

$a = array(10, 20, 30, 40, 50, 60, 70, 80, 90, 100);

$b = 50;

for ($i = 0; $i < count($a); $i++) {

    if ($a[$i] == $b) {
        echo "Value exists";
        break;
    }

}

?>