<?php
session_start();
require("../modules/database.php");
$answer = array(
    "code" => 404,
    "message" => "no data"
);


if (isset($_GET["checkIfCatEmployed"])) {
    $userID = $_SESSION["userID"];
    $toolID = $_GET["checkIfCatEmployed"];
    $sql = "SELECT * FROM ownedTools WHERE ownedToolID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $toolID);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row["catID"] != null) {
            $sqlCat = "SELECT * FROM ownedCats join cat on cat.catID = ownedCats.catID WHERE ownedCats.ownedCatID = ?";
            $stmt = $conn->prepare($sqlCat);
            $stmt->bind_param("i", $row["ownedCatID"]);
            $stmt->execute();
            $resultCat = $stmt->get_result();
            $rowCat = $resultCat->fetch_assoc();
            $answer["cat"] = array(
                "ownedCatID" => $rowCat["ownedCatID"],
                "catID" => $rowCat["catID"],
                "catName" => $rowCat["name"],
                "catMultiplicator" => $rowCat["multiplicator"]
            );
            $answer["activeProduction"] = $row["activeProduction"];
            $answer["code"] = 200;
            $answer["message"] = "Cat employed";
            $answer["catID"] = $row["catID"];
        } else {
            $answer["code"] = 404;
            $answer["message"] = "No cat employed";
        }
    } else {
        $answer["code"] = 404;
        $answer["message"] = "Tool not found";
    }

}


if (isset($_GET["fetchAllCats"])) {
    $sql = "SELECT * FROM cat";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $allCats[] = array(
            "catID" => $row["catID"],
            "catName" => $row["name"],
            "catImage" => "../resources/images/cats/" . $row["catID"] . ".png",
            "catMultiplicator" => $row["multiplicator"],
            "basePrice" => $row["base_price"],
        );
    }
    $answer["code"] = 200;
    $answer["message"] = "Data retrieved successfully";
    $answer["allCats"] = $allCats;
}


if (isset($_GET["buyCat"])) {
    $catID = $_GET["buyCat"];
    $userID = $_SESSION["userID"];
    $money = $_SESSION["money"];

    try {
        $sql = "SELECT * FROM cat WHERE catID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $catID);
        $stmt->execute();
        $result = $stmt->get_result();
        $cat_sql = $result->fetch_assoc();

        if ($cat_sql) {
            if ($money >= $cat_sql["base_price"]) {
                $sql = "INSERT INTO ownedCats (userID, catID, cat_level) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $level = 1;
                $stmt->bind_param("isi", $userID, $catID, $level);
                if ($stmt->execute()) {
                    $_SESSION["money"] -= $cat_sql["base_price"];
                    $answer["code"] = 200;
                    $answer["message"] = "cat bought successfully";
                    $sql = "UPDATE user SET money = ? WHERE userID = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("di", $_SESSION["money"], $userID);
                    $stmt->execute();
                
                } else {
                    throw new Exception("Error buying cat");
                }
            } else {
                throw new Exception("Not enough money");
            }
        } else {
            throw new Exception("cat not found");
        }
    } catch (mysqli_sql_exception | Exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error: " . $e->getMessage();
    }
}

if (isset($_GET["fetchOwnedUnemployedCats"])) {
    $userID = $_SESSION["userID"];
    $sql = "SELECT * FROM ownedCats
    join cat on cat.catID = ownedCats.catID 
     WHERE userID = ? AND ownedCats.toolID IS NULL";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $result = $stmt->get_result();
    $ownedCats = array();
    while ($row = $result->fetch_assoc()) {
        $ownedCats[] = array(
            "ownedCatID" => $row["ownedCatID"],
            "catID" => $row["catID"],
            "catName" => $row["name"],
            "catLevel" => $row["cat_level"],
        );
    }
    $answer["code"] = 200;
    $answer["message"] = "Data retrieved successfully";
    $answer["ownedCats"] = $ownedCats;
}

if (isset($_GET["employCat"]) && isset($_GET["ownedCat"]) && isset($_GET["catID"])) {
    $ownedToolID = $_GET["employCat"];
    $ownedCatID = $_GET["ownedCat"];
    $catID = $_GET["catID"];
    $userID = $_SESSION["userID"];

    try {
        $sql = "Select ownedCatID from ownedTools WHERE ownedToolID = ?";
        $stmt = $conn->prepare($sql);  
        $stmt->bind_param("i", $ownedToolID);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($row["ownedCatID"] != null) {
                $answer["codeCatAlreadyEmployed"] = 200;
                $answer["message"] = "Tool already has a cat employed";
                $answer["alreadyOwnedCatID"] = $row["ownedCatID"];
            } else {
                $answer["codeCatAlreadyEmployed"] = 400;
            }
        }

    } catch (Exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error: " . $e->getMessage();
    }

    try {
        $sql = "UPDATE ownedTools SET ownedCatID = ?, catID = ? WHERE ownedToolID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iis", $ownedCatID, $catID, $ownedToolID);
        if ($stmt->execute()) {
            $sql = "UPDATE ownedCats SET toolID = ? WHERE ownedCatID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $ownedToolID, $ownedCatID);
            $stmt->execute();
            $answer["code"] = 200;
            $answer["message"] = "Cat employed successfully";
        } else {
            throw new Exception("Error employing cat");
        }
    } catch (mysqli_sql_exception | Exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error: " . $e->getMessage();
    }
} 

if (isset($_GET["fetchCatDetails"])) {
    $ownedCatID = $_GET["fetchCatDetails"];
    $userID = $_SESSION["userID"];
    $sql = "SELECT ownedCats.cat_level, cat.name, cat.base_price, cat.catID FROM ownedCats JOIN cat ON ownedCats.catID = cat.catID WHERE ownedCats.ownedCatID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ownedCatID);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $level = $row["cat_level"];
        $basePrice = $row["base_price"];
        $levelUpPrice = $basePrice * ($level * 4); 
        $answer["code"] = 200;
        $answer["message"] = "Cat details retrieved successfully";
        $answer["cat"] = [
            "ownedCatID" => $ownedCatID,
            "catID" => $row["catID"],
            "catName" => $row["name"],
            "catLevel" => $level,
            "levelUpPrice" => $levelUpPrice
        ];
    } else {
        $answer["code"] = 404;
        $answer["message"] = "Cat not found";
    }
}

if (isset($_GET["levelUpCat"])) {
    $ownedCatID = $_GET["levelUpCat"];
    $userID = $_SESSION["userID"];
    $sql = "SELECT ownedCats.cat_level, cat.base_price FROM ownedCats join cat on cat.catID = ownedCats.catID WHERE ownedCats.ownedCatID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ownedCatID);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $level = $row["cat_level"];
         $basePrice = $row["base_price"];
        $levelUpPrice = $basePrice * $level; 
        if ($_SESSION["money"] >= $levelUpPrice) {
            $newLevel = $level + 1;
            $sql = "UPDATE ownedCats SET cat_level = ? WHERE ownedCatID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $newLevel, $ownedCatID);
            $stmt->execute();
            $_SESSION["money"] -= $levelUpPrice;
            $sql = "UPDATE user SET money = ? WHERE userID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("di", $_SESSION["money"], $userID);
            $stmt->execute();
            $answer["code"] = 200;
            $answer["newLevel"] = $newLevel;
            $answer["message"] = "Cat leveled up successfully";
        } else {
            $answer["code"] = 400;
            $answer["message"] = "Not enough money to level up cat.";
        }
    } else {
        $answer["code"] = 404;
        $answer["message"] = "Cat not found";
    }
}


if (isset($_GET["updateCatToolStatus"])) {
    $ownedCatID = $_GET["updateCatToolStatus"];

    $sql = "UPDATE ownedCats SET toolID = NULL WHERE ownedCatID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ownedCatID);
    if ($stmt->execute()) {
        $answer["code"] = 200;
        $answer["message"] = "Cat tool status updated successfully";
    } else {
        $answer["code"] = 500;
        $answer["message"] = "Error updating cat tool status";
    }

}
echo json_encode($answer);

?>
