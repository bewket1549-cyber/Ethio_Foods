<?php

include("db_connection.php");

$create_items_table="create table if not exists $dbname.$Food_Drink 
(ID int primary key auto_increment,Name varchar(20) unique,Optional_Name varchar(50),Eat_Drink varchar(10),Yethom_Yefsk varchar(10),Eat_Drink_way varchar(10),Image_path varchar(30),Price varchar(20),Description varchar(500),video_Link varchar(255));";

if(!$conn->query($create_items_table))
    {
      echo "items table not created";
    }
if($_SERVER["REQUEST_METHOD"] == "POST") {
 if(isset($_POST["save"])) {

    $name=trim($_POST["Name"]);
    $optional_name=trim($_POST["Optional_Name"]);
    $eat_drink=trim($_POST["eat_drink_option"]);
    $yetsom_yefsk=trim($_POST["yetsom_yefsk_option"]);
    $eat_drink_way=trim($_POST["Eat/Drink_way"]);
    $image_name=$_FILES["image"]["name"];
    $price=trim($_POST["Price"]);
    $description=trim($_POST["Description"]);
    $video_link=$_POST["Video_Link"];

    $Food_Location="../assets/images/Foods/";
    $Drink_Location="../assets/images/Drinks/";
    $temp_name=$_FILES["image"]["tmp_name"];

    $image_file_type=strtolower(pathinfo($image_name,PATHINFO_EXTENSION));

    if($image_file_type == 'png' || $image_file_type == 'jpg') {
        
        if($_FILES["image"]["size"] < 10*1024*1024) {
            if($eat_drink == "Eat"){
                $target_location=$Food_Location.basename($image_name);
            }
            else 
                $target_location=$Drink_Location.basename($image_name);
        }

        if(move_uploaded_file($temp_name,$target_location)){
            $insert_item_sql=$conn->prepare("insert into $dbname.$Food_Drink
            (Name,Optional_Name,Eat_Drink,Yethom_Yefsk,Eat_Drink_Way,Image_path,Price,Description,video_Link) values(?,?,?,?,?,?,?,?,?)");
            
            $insert_item_sql->bind_param("sssssssss",$name,$optional_name,$eat_drink,$yetsom_yefsk,$eat_drink_way,$target_location,$price,$description,$video_link);

            if(!$insert_item_sql->execute())
                {
                    echo "not inserted due to".$conn->error;
                }
                else {
                    header("Location: ../admin/upload_item.php");
                }
        }
    }

 }
}

?>