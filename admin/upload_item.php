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
                <form action="" method="post" id="formInput">
                    <p>ID: <input class="input_field" type="text" placeholder="Enter a unique ID" id="id" required> <span id="exist_id_message"></span></p>
                    <p>Name: <input class="input_field" type="text" placeholder="Enter food/drink name" id="name" required></p>
                    <p>Eat/Drink: <select class="input_field" name="eat_drink_option" id="eat_drink" required><option value="eat_option" id="eat-option">Eat</option>
                        <option value="drink_opton" id="drink_opton">Drink</option></select></p>
                    <p>Optional Name: <input class="input_field" type="text" placeholder="Enter food/drink optional name" id="optional_name" required></p>
                    <p>Yetsom/yefsk: <select class="input_field" name="yetsom_yefsk_option" id="yetsom_yefsk" required><option value="yetsom_option" id="yetsom-option">Yetsom</option>
                        <option value="yefsk_opton" id="yefsk_opton">Yefsk</option></select></p>
                    <p>Abelal/Atetat: <input class="input_field" type="text" placeholder="Enter Abelal/Atetat" id="eat_way" required></p>
                    <p>Upload image: <input class="input_field" type="file" id="upload_image" required></p>
                    <p>Price: <input class="input_field" type="text" placeholder="Enter the minimum and maximum price in ETB" id="price" required></p>
                    <p>Description: <textarea class="input_field" rows="4"  id="description" required>List various items to make the food/drink.</textarea></p>
                    <br><br><p>Video link: <input class="input_field" type="url" placeholder="https://youtube.com.food" id="video_link" required></p>
                    <br><p id="detail_info_upload">Detail information about the <span>"name of food/drink"</span></p>
                    <p><button type="submit" name="submit" id="save">Save</button> <button id="delete">Delete</button></p>
                </form>
                </div>
            </div>
        </div>
        <script src="../assets/js/upload_item.js" type="text/javascript"></script>
    </body>
</html>