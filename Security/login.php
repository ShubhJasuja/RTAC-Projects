<?php

require_once "connection.php";

try {

    // Receive form data
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if (!is_string($username) || !is_string($password)
        || $username === "" || $password === "") {
        exit("Invalid username or password");
    }

    // Retrieve user and elapsed time
    $sql = "SELECT *,
            TIMESTAMPDIFF(SECOND, lastloginattempt, NOW())
            AS elapsedSeconds
            FROM users WHERE username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();

    // Check whether user exists
    if (!$user) {
        exit("Invalid username or password");
    }

    $id = $user["id"];
    $count = $user["invalidLoginCount"];
    $lastAttempt = $user["lastloginattempt"];

    // Reset count if one hour has elapsed
    if ($lastAttempt !== null &&
        $user["elapsedSeconds"] >= 3600) {

        $sql = "UPDATE users
                SET invalidLoginCount = 0,
                    lastloginattempt = NULL
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $count = 0;
    }

    // Check account lockout
    if ($count > 5) {
        exit("You are locked out for 1 hour");
    }

    // Verify password
    if (password_verify($password, $user["password"])) {

        // Reset failed attempts
        $sql = "UPDATE users
                SET invalidLoginCount = 0,
                    lastloginattempt = NULL
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        echo "Login successful";

    } else {

        // Increment failed attempts
        $sql = "UPDATE users
                SET invalidLoginCount = invalidLoginCount + 1,
                    lastloginattempt = NOW()
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($count + 1 > 5) {
            echo "You are locked out for 1 hour";
        } else {
            echo "Invalid username or password";
        }
    }

    $stmt->close();
    $conn->close();

} catch (Throwable $e) {

    // Record technical error privately
    error_log($e->getMessage());

    // Display only a user-friendly message
    echo "Something went wrong. Please try again later.";
}