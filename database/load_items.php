<?php 

require_once __DIR__ ."/db_connection.php";

header("Content-Type: application/json; charset=utf-8");

if($_SERVER["REQUEST_METHOD"] !== "POST")  {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit();
}

$catagory=$_POST["catagory"] ?? "";

if($catagory === "All") {
    $all_sql="select * from $dbname.$Food_Drink order by ID desc;";

    $result= $conn->query($all_sql);
}

else if($catagory === "Eat" || $catagory === "Drink") {
    $food_drink_sql="select * from $dbname.$Food_Drink where Eat_Drink= ? ;";

    $foodORdrink_stmt= $conn->prepare($food_drink_sql);

    $foodORdrink_stmt->bind_param("s",$catagory);

    $foodORdrink_stmt->execute();

    $result=$foodORdrink_stmt->get_result();
}

else {
    http_response_code(400);
    echo json_encode(["error" => "Invalid catagory"]);
    exit();
}

$items = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($items);

?>