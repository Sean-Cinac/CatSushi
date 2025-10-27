<?php
require '../modules/database.php';
session_start();

$answer = array(
    "code" => 404,
    "registered" => false,
    "message" => "No data received"
);

if (isset($_POST["username"]) && isset($_POST["password"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
   

    $pwhash = password_hash($password, PASSWORD_BCRYPT);

    try {
        $sql = "SELECT * FROM user WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $existingUser = $result->fetch_assoc();
            if ($existingUser['username'] === $username) {
                $answer["code"] = 409;
                $answer["message"] = "Der Benutzername ist bereits vergeben!";
            }
        } else {
            $money = 200;
            $level = 1;
            $sql = "INSERT INTO user (username, password, money, level) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdd", $username, $pwhash, $money, $level);
            $stmt->execute();

            $_SESSION["loggedIn"] = true;
            $_SESSION["username"] = $username;
            $_SESSION["money"] = $money;
            $_SESSION["level"] = $level;

            $answer["code"] = 200;
            $answer["registered"] = true;
            $answer["loggedIn"] = true;
            $answer["message"] = "Registrierung erfolgreich!";
        }
    } catch (mysqli_sql_exception $e) {
        $answer["code"] = $e->getCode();
        $answer["message"] = $e->getMessage();
    }
} else {
    $answer["code"] = 400;
    $answer["message"] = "Fehlende Daten!";
}

echo json_encode($answer);
?>