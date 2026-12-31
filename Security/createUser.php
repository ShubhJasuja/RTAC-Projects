<?php

require_once "connection.php";

try {
    $username = "Shubh";
    $password = password_hash("Hello123", PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    echo "User created successfully";

    $stmt->close();
    $conn->close();

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    echo "Unable to create user.";
}