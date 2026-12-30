<?php

$a = "File handling is an important part of any web application. You often need to open and process a file for different tasks.";

if (!is_dir("files")) {
    mkdir("files");
}

file_put_contents("files/file.txt", $a);

echo "Content written successfully";

?>