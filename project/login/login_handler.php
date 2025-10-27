<?php
session_start();
require '../modules/database.php';

$answer = array(
    "code" => 404,
    "loggedIn" => false,
    "message" => "Invalid credentials"
);

if (isset($_POST["username"]) && isset($_POST["password"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    try {
        $sql = "SELECT * FROM user WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_sql = $result->fetch_assoc();

        if ($user_sql && password_verify($password, $user_sql["password"])) {
            $_SESSION["loggedIn"] = true;
            $_SESSION["username"] = $user_sql["username"];
            $_SESSION["money"] = $user_sql["money"];
            $_SESSION["level"] = $user_sql["level"];
            $_SESSION["userID"] = $user_sql["userID"];

            $answer["code"] = 200;
            $answer["loggedIn"] = true;
            $answer["message"] = "Login successful";
        } else {
            $answer["code"] = 401;
            $answer["message"] = "Falscher username oder Passwort!"; 
        }
    } catch (mysqli_sql_exception $e) {
        $answer["code"] = $e->getCode();
        $answer["message"] = $e->getMessage();
    }
}

echo json_encode($answer);
?>
