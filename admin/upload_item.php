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
                <label for="">Search Food፡ <input id="search_box_on_admin" type="search" placeholder="search foods/drinks" list="food_drink_lists"> <button id="add_new">Add new</button></label>
                  
                  <?php 

                  $all_item='<datalist id="food_drink_lists"><option value="" id=""></option></datalist>';

                    ?>

            </div>
            <div class="fields">
                <form action="" method="post">
                    <p>ID: <input class="input_field" type="text" placeholder="Enter a unique ID" required> <span id="exist_id_message"></span></p>
                    <p>Name: <input class="input_field" type="text" placeholder="Enter food/drink name" required></p>
                    <p>Eat/Drink: <select class="input_field" name="eat_drink_option" id="eat_drink" required><option value="eat_option" id="eat-option">Eat</option>
                        <option value="drink_opton" id="drink_opton">Drink</option></select></p>
                    <p>Optional Name: <input class="input_field" type="text" placeholder="Enter food/drink optional name" required></p>
                    <p>Yetsom/yefsk: <select class="input_field" name="yetsom_yefsk_option" id="yetsom_yefsk" required><option value="yetsom_option" id="yetsom-option">Yetsom</option>
                        <option value="yefsk_opton" id="yefsk_opton">Yefsk</option></select></p>
                    <p>Abelal/Atetat: <input class="input_field" type="text" placeholder="Enter Abelal/Atetat" required></p>
                    <p>Upload image: <input class="input_field" type="file" id="upload_image" required></p>
                    <p>Price: <input class="input_field" type="text" placeholder="Enter the minimum and maximum price in ETB" required></p>
                    <p>Description: <textarea class="input_field" rows="4"  id="text_area_upload" required>List various items to make the food/drink.</textarea></p>
                    <br><p>Video link: <input class="input_field" type="url" placeholder="https://youtube.com.food" required></p>
                    <p id="detail_info_upload">Detail information about the <span>"name of food/drink"</span></p>
                    <p><button type="submit" name="submit" id="save">Save</button> <button id="delete">Delete</button></p>
                </form>
                </div>
            </div>
        </div>
        <script src="../assets/js/upload_item.js"></script>
    </body>
</html>