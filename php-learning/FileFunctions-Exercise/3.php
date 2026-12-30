<?php

if (file_exists("files/file.txt")) {
    $a = file_get_contents("files/file.txt");
    echo $a;
} else {
    echo "File not found";
}

?>