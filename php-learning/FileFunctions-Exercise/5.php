<?php

if (!is_dir("newdir")) {
    mkdir("newdir");
}

file_put_contents("newdir/test.txt", "Test for dir");

echo "Directory and file created successfully";

?>