<?php

$a = scandir(".");

foreach ($a as $value) {

    if ($value == "." || $value == "..") {
        continue;
    }

    if (is_dir($value)) {

        echo $value . " is a directory <br>";

    } else {

        $extension = pathinfo($value, PATHINFO_EXTENSION);

        echo $value . " is a file. Extension: " 
             . $extension . "<br>";

    }
}

?>