<?php
include("includes/header.php");
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Ethio_Foods_Dashboard</title>
        <link rel="stylesheet" href="assets/css/header.css" type="text/css">
        <link rel="stylesheet" href="assets/css/dashboard.css" type="text/css">
        <link rel="stylesheet" href="assets/css/footer.css" type="text/css">
    </head>
    <body>
        <div id="collect_all_dashboard">
            <div class="searchers">
                <label for="">Search Food፡ <input id="search" placeholder="search foods & drinks" list="list_of_foods_drinks"> <button id="drink_button">Drink</button><button id="food_button">Food</button><button id="all_button">All</button></label>
                <datalist id="list_of_foods_drinks">
                    <option value="list of foods & drinks"></option>
                </datalist>
            </div>
            <div id="one_item_box">
            <div class="box_pack">
                <div class="left_box">
                    <p class="left_box_item">Name</p>
                    <p class="left_box_item">"Name of food"</p>
                    <p class="left_box_item">"Eat/Drink"</p><hr>
                    <p class="left_box_item">Optional Name</p>
                    <p class="left_box_item">"Optional Name"</p><hr>
                    <p class="left_box_item">Yetsom/yefsk</p>
                    <p class="left_box_item">"tsom/fsk"</p><hr>
                    <p class="left_box_item">Abelal/Atetat</p>
                    <p class="left_box_item">"abelal/atetat"</p>
                </div>
                <div class="center_box">
                        <img class="center_dashboard_image" src="" alt="image of food/drink">
                </div>    
                <div class="right_box">
                    <p class="right_box_item">Price</p>
                    <p class="right_box_item">"price range"</p><hr>
                    <p class="right_box_item">Description</p>
                    <div class="description">
                        <p>"Description text"</p>
                    </div><hr>
                    <p class="right_box_item">Abelat/Atetat Video link</p>
                    <p class="right_box_item">"video url"</p>
                </div>
            </div>
            <p class="detail_information">Detail information about the <span>"name of food/drink"</span></p>
            </div>
        </div>
    </body>
</html>
<?php
include("includes/footer.php");
?>
