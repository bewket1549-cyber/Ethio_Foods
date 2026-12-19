<?php
session_start();

if(!isset($_SESSION["admin_email"])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Ethio_Foods_Uploading</title>
        <link rel="stylesheet" href="../assets/css/upload_item.css" type="text/css">
    </head>
    <body>
        <div>
           <div class="upload_header">
            <p>Ethiopian Food and Drink Menus Food and Drink Uploading Page <button id="logout">Logout</button> </p>            
           </div>
            <div class="search_line">
                <label>Search Food፡ <input id="search_box_on_admin" type="search" placeholder="search foods/drinks" list="food_drink_lists"> <button type="button" id="add_new">Add new</button></label>
            </div>
            <div class="fields">
                <form action="../database/add_item.php" method="post" id="formInput" enctype="multipart/form-data">
                    <p>Name: <input class="input_field" type="text" placeholder="Enter food/drink name" name="Name" id="name" required></p>
                    <p>Optional Name: <input class="input_field" type="text" placeholder="Enter food/drink optional name" name="Optional_Name" id="optional_name" required></p>
                    <p>Eat/Drink: <select class="input_field" name="eat_drink_option" id="eat_drink" required>
                        <option value="Eat" id="eat-option">Eat</option>
                        <option value="Drink" id="drink_opton">Drink</option></select></p>
                    <p>Yetsom/yefsk: <select class="input_field" name="yetsom_yefsk_option" id="yetsom_yefsk" required>
                        <option value="Yetsom" id="yetsom-option">Yetsom</option>
                        <option value="Yefsk" id="yefsk_opton">Yefsk</option></select></p>
                    <p>Abelal/Atetat: <input class="input_field" type="text" placeholder="Enter Abelal/Atetat" name="Eat/Drink_way" id="eat_way" required></p>
                    <p>Upload image: <input class="input_field" type="file" name="image" id="upload_image" required></p>
                    <p>Price: <input class="input_field" type="text" placeholder="Enter the minimum and maximum price in ETB" name="Price" id="price" required></p>
                    <p>Description: <textarea class="input_field" name="Description" rows="4"  id="description" required>List various items to make the food/drink.</textarea></p>
                    <br><br><p>Video link: <input class="input_field" type="url" placeholder="https://youtube.com.food" name="Video_Link" id="video_link" required></p>
                    <br><p id="detail_info_upload">Detail information about the <span>"name of food/drink"</span></p>
                    <p><button type="submit" name="save" id="save">Save</button> <button id="delete" name="delete">Delete</button></p>
                </form>
                </div>
            </div>
        </div>
        <script src="../assets/js/upload_item.js" type="text/javascript"></script>
    </body>
</html>