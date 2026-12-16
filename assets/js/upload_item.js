var add_new=document.getElementById("add_new");
var ID=document.getElementById("id");
var item_name=document.getElementById("name");
var optional_name=document.getElementById("optional_name");
var eat_way=document.getElementById("eat_way");
var upload_image=document.getElementById("upload_image");
var price=document.getElementById("price");
var description=document.getElementById("description");
var video_link=document.getElementById("video_link");

function start() {

    add_new.addEventListener("click",clearInputFields,false);

}

function clearInputFields() {
    
    ID.value = "";
    item_name.value="";
    optional_name.value="";
    eat_way.value="";
    upload_image.value="";
    price.value="";
    description.value="";
    video_link.value="";
}

window.addEventListener("load",start,false);