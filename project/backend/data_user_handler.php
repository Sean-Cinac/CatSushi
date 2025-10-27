<?php
session_start();
require("../modules/database.php");
$answer = array(
    "code" => 404,
    "message" => "no data"
);



if (isset($_GET["updateMoney"])) {
    $money = $_GET["updateMoney"];
    $userID = $_SESSION["userID"];

    try {
        $sql = "UPDATE user SET money = ? WHERE userID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ds", $money, $userID);
        $stmt->execute();

        $_SESSION["money"] = $money;
        $answer["code"] = 200;
        $answer["message"] = "Money updated successfully";
    } catch (mysqli_sql_exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error updating money: " . $e->getMessage();
    }
}

if (isset($_GET["updateUserLevel"])) {
    $userID = $_SESSION["userID"];


    $sql = "SELECT * FROM user WHERE userID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userID);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_sql = $result->fetch_assoc();
    $level = $user_sql["level"];
    $sushiSold = $user_sql["sushiSold"];
    $moneyMade = $user_sql["moneyMade"];
    $levelup = 0;

    $levelUpReq = $level * (pow(10, $level));
    

    if ($moneyMade >= $levelUpReq) {
        $levelup = 1;
    } else {
        $levelup = 0;
    }
    try {
        $sql = "UPDATE user SET level = level + ? WHERE userID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ds", $levelup, $userID);
        $stmt->execute();

        $_SESSION["level"] = $level;
        if ($levelup > 0) {
            $answer["code"] = 200;
        } else {
            $answer["code"] = 204; 
        }
        $answer["message"] = "Level updated successfully";
    } catch (mysqli_sql_exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error updating level: " . $e->getMessage();
    }
}


if (isset($_GET["fetchUserData"])) {
    $userID = $_SESSION["userID"];

    try {
        $sql = "SELECT * FROM user WHERE userID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_sql = $result->fetch_assoc();

        if ($user_sql) {
            
            $sushiSold = $user_sql["sushiSold"];
            $moneyMade = $user_sql["moneyMade"];
            $level = $user_sql["level"];

            $levelUpReq = $level * (pow(10, $level));
            $answer["MoneyEarnedForNextLevel"] = $levelUpReq - $moneyMade;
            
        
            $answer["code"] = 200;
            $answer["message"] = "User data retrieved successfully";
            $answer["money"] = $user_sql["money"];
            $answer["level"] = $user_sql["level"];
            $answer["userID"] = $user_sql["userID"];
            $answer["username"] = $user_sql["username"];
            $answer["sushiSold"] = $user_sql["sushiSold"];
            $answer["moneyMade"] = $user_sql["moneyMade"];

            $_SESSION["userID"] = $user_sql["userID"];
            $_SESSION["money"] = $user_sql["money"];
            $_SESSION["level"] = $user_sql["level"];
            $_SESSION["username"] = $user_sql["username"];
        } else {
            $answer["code"] = 404;
            $answer["message"] = "User not found";
        }
    } catch (mysqli_sql_exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error fetching data: " . $e->getMessage();
    }
}



if (isset($_GET["sellSushi"])) {
    $price = $_GET["sellSushi"];
    $userID = $_SESSION["userID"];
    $money = $_SESSION["money"];

    try {
        $sql = "UPDATE user SET money = money + ?, sushiSold = sushiSold + 1, moneyMade = moneyMade + ? WHERE userID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ddi", $price, $price, $userID);
        if ($stmt->execute()) {
            $_SESSION["money"] += $price;
            $answer["code"] = 200;
            $answer["message"] = "Sushi sold successfully";
        } else {
            throw new Exception("Error selling sushi");
        }
    } catch (mysqli_sql_exception | Exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error: " . $e->getMessage();
    }
}
echo json_encode($answer);
?>
