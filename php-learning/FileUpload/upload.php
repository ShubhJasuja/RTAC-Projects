<?php

function getGUID() {
    return bin2hex(random_bytes(16));
}

if (!isset($_FILES["myfile"])) {
    exit("No file received");
}

$file = $_FILES["myfile"];

if ($file["error"] == UPLOAD_ERR_OK) {

    $name = $file["name"];
    $tmp = $file["tmp_name"];
    $size = $file["size"];

    $type = mime_content_type($tmp);

    if ($type != "application/pdf") {
        exit("Only PDF files are allowed");
    }

    $newName = getGUID() . ".pdf";

    $folder = "C:/xampp/practice_uploads/";

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $destination = $folder . $newName;

    if (move_uploaded_file($tmp, $destination)) {

        echo "File uploaded successfully <br>";
        echo "Original name: " . htmlspecialchars($name) . "<br>";
        echo "New name: " . $newName . "<br>";
        echo "Size: " . $size . " bytes";

    } else {
        echo "Failed to move file";
    }

} else {
    echo "Error uploading file";
}

?>