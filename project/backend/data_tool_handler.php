<?php
session_start();
require("../modules/database.php");

$answer = array(
    "code" => 404,
    "message" => "no data"
);


if (isset($_GET["fetchTools"])) {
    $userID = $_SESSION["userID"];
    $sql = "SELECT ownedTools.ownedToolID, ownedTools.toolID as toolID, tool.name as toolname, tool.sushiProduct as sushiProduct, ownedTools.level as toolLevel
                        FROM ownedTools 
                        join tool on tool.toolID = ownedTools.toolID 
                        WHERE ownedTools.userID = $userID";
    $result = $conn->query($sql);
    $ownedTools = array();
    while ($row = $result->fetch_assoc()) {
        $ownedTools[] = array(
            "ownedToolID" => $row["ownedToolID"],
            "catID" => $row["catID"] ?? null,
            "toolID" => $row["toolID"],
            "toolName" => $row["toolname"],
            "sushiProduct" => $row["sushiProduct"],
            "toolLevel" => $row["toolLevel"],
            "toolImage" => "../resources/images/tools/" . $row["toolID"] . ".png",

        );
    }
    $answer["code"] = 200;
    $answer["message"] = "Data retrieved successfully";
    $answer["ownedTools"] = $ownedTools;

}

if (isset($_GET["fetchUserTool"])) {
    $userID = $_SESSION["userID"];
    $ownedToolID = $_GET["fetchUserTool"];
    $sql = "SELECT * FROM ownedTools WHERE ownedToolID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $ownedToolID);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $answer["code"] = 200;
        $answer["message"] = "Tool found";
        $answer["tool"] = array(
            "ownedToolID" => $row["ownedToolID"],
            "toolID" => $row["toolID"],
            "toolLevel" => $row["level"],
        );
    }
    $sql = "SELECT * FROM tool WHERE toolID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $row["toolID"]);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $answer["tool"]["toolName"] = $row["name"];
        $answer["tool"]["sushiProduct"] = $row["sushiProduct"];
        $answer["tool"]["basePrice"] = $row["basePrice"];
     } else {
        $answer["code"] = 404;
        $answer["message"] = "Tool not found";
    }
}

if (isset($_GET["setActiveProduction"]) && isset($_GET["startProductionState"])) {

    $userID = $_SESSION["userID"];
    $toolID = $_GET["setActiveProduction"];
    $activeProduction = $_GET["startProductionState"];
    $sql = "UPDATE ownedTools SET activeProduction = ? WHERE ownedToolID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $activeProduction, $toolID);
    if ($stmt->execute()) {
        $answer["code"] = 200;
        $answer["message"] = "Active production set successfully";
    } else {
        $answer["code"] = 500;
        $answer["message"] = "Error setting active production";
    }
}


if (isset($_GET["levelUpTool"]) && isset($_GET["levelUpPrice"])) {
    $userID = $_SESSION["userID"];
    $toolID = $_GET["levelUpTool"];
    $price = $_GET["levelUpPrice"];
    if ($_SESSION["money"] < $price) {
        $answer["code"] = 400;
        $answer["message"] = "Not enough money to level up the tool";
        echo json_encode($answer);
        exit();
    }
    $sql = "SELECT * FROM ownedTools WHERE ownedToolID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $toolID);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
            $newLevel = $row["level"] + 1;
            $sqlUpdate = "UPDATE ownedTools SET level = ? WHERE ownedToolID = ?";
            $stmtUpdate = $conn->prepare($sqlUpdate);
            $stmtUpdate->bind_param("is", $newLevel, $toolID);
            if ($stmtUpdate->execute()) {
                $sqlUserUpdate = "UPDATE user SET money = money - ? where userID = ?";
                $stmtUpdate = $conn->prepare($sqlUserUpdate);
                $stmtUpdate->bind_param("di", $price, $userID);
          
                if ($stmtUpdate->execute()) {
                    $answer["code"] = 200;
                    $answer["message"] = "Tool leveled up successfully";
                }
               
            } else {
                throw new Exception("Error leveling up tool");
            }
    } else {
        throw new Exception("Tool not found");
    }
}


if (isset($_GET["fetchAllTools"])) {
    $sql = "SELECT * FROM tool";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $allTools[] = array(
            "toolID" => $row["toolID"],
            "toolName" => $row["name"],
            "sushiProduct" => $row["sushiProduct"],
            "toolImage" => "../resources/images/tools/" . $row["toolID"] . ".png",
            "basePrice" => $row["basePrice"],
        );
    }
    $answer["code"] = 200;
    $answer["message"] = "Data retrieved successfully";
    $answer["allTools"] = $allTools;
}



if (isset($_GET["buyTool"])) {
    $toolID = $_GET["buyTool"];
    $userID = $_SESSION["userID"];
    $money = $_SESSION["money"];

    try {
        $sql = "SELECT * FROM tool WHERE toolID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $toolID);
        $stmt->execute();
        $result = $stmt->get_result();
        $tool_sql = $result->fetch_assoc();

        if ($tool_sql) {
            if ($money >= $tool_sql["basePrice"]) {
                $sql = "INSERT INTO ownedTools (userID, toolID, level) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $level = 1;
                $stmt->bind_param("isi", $userID, $toolID, $level);
                if ($stmt->execute()) {
                    $answer["code"] = 200;
                    $answer["message"] = "Tool bought successfully";
                    $sql = "UPDATE user SET money = money - ? WHERE userID = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("di", $tool_sql["basePrice"], $userID);
                    $stmt->execute();
                
                } else {
                    throw new Exception("Error buying tool");
                }
            } else {
                throw new Exception("Not enough money");
            }
        } else {
            throw new Exception("Tool not found");
        }
    } catch (mysqli_sql_exception | Exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error: " . $e->getMessage();
    }
}

if (isset($_GET["startProduction"])) {
    $ownedToolID = $_GET["startProduction"];
    $userID = $_SESSION["userID"];
    $money = $_SESSION["money"];

    try {
        $sql = "SELECT * FROM ownedTools WHERE ownedToolID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $ownedToolID);
        $stmt->execute();
        $result = $stmt->get_result();
        $tool_sql = $result->fetch_assoc();

        $answer["ownedToolID"] = $tool_sql["ownedToolID"];
        $answer["toolID"] = $tool_sql["toolID"];
        $toolID = $tool_sql["toolID"];
        $answer["toolLevel"] = $tool_sql["level"];

        $sql = "SELECT * from cat where catID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $tool_sql["catID"]);
        $stmt->execute();
        $result = $stmt->get_result();
        $cat_sql = $result->fetch_assoc();

        $answer["catID"] = $tool_sql["catID"];
        $answer["catName"] = $cat_sql["name"];
        $answer["catMultiplicator"] = $cat_sql["multiplicator"];

        $sql = "SELECT * from ownedCats where ownedCatID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $tool_sql["ownedCatID"]);
        $stmt->execute();
        $result = $stmt->get_result();
        $ownedCat_sql = $result->fetch_assoc();

        $answer["catLevel"] = $ownedCat_sql["cat_level"];
        

        $sql = "SELECT * FROM tool WHERE toolID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $toolID);
        $stmt->execute();
        $result = $stmt->get_result();
        $tool_sql = $result->fetch_assoc();

    
        

        $sql = "SELECT * from sushi where sushiID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $tool_sql["sushiProduct"]);
        $stmt->execute();
        $result = $stmt->get_result();  
        $sushi_sql = $result->fetch_assoc();

        $answer["sushiID"] = $tool_sql["sushiProduct"];
        $answer["sushiName"] = $sushi_sql["name"];
        $answer["sellingPrice"] = $sushi_sql["sellingPrice"];
        $answer["code"] = 200;
        $answer["message"] = "Production started successfully";
        
    } catch (mysqli_sql_exception | Exception $e) {
        $answer["code"] = 500;
        $answer["message"] = "Error: " . $e->getMessage();
    }
}
echo json_encode($answer);

?>
    