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
                <label for="">Search Food፡ <input id="search_box_on_admin" type="search" placeholder="search foods/drinks"> <button id="add_new">Add new</button></label>
            </div>
            <div class="fields">
                    <p>ID: <input class="input_field" type="text" placeholder="Enter a unique ID">"This ID is already exist"</span></p>
                    <p>Name: <input class="input_field" type="text" placeholder="Enter food/drink name"></p>
                    <p>Eat/Drink: <input class="input_field" type="text" placeholder="Say Eat/Drink"></p>
                    <p>Optional Name: <input class="input_field" type="text" placeholder="Enter food/drink optional name"></p>
                    <p>Yetsom/yefsk: <input class="input_field" type="text" placeholder="Say yetsm/Yefsk"></p>
                    <p>Abelal/Atetat: <input class="input_field" type="text" placeholder="Enter Abelal/Atetat"></p>
                    <p>Upload image: <input class="input_field" type="file" id="upload_image"></p>
                    <p>Price: <input class="input_field" type="text" placeholder="Enter the minimum and maximum price in ETB"></p>
                    <p>Description: <textarea class="input_field" rows="4"  id="text_area_upload">List various items to make the food/drink.</textarea></p>
                    <br><p>Video link: <input class="input_field" type="url" placeholder="https://youtube.com.food"></p>
                    <p id="detail_info_upload">Detail information about the <span>"name of food/drink"</span></p>
                    <p><button id="save">Save</button> <button id="delete">Delete</button></p>
                </div>
            </div>

        </div>
    </body>
</html>