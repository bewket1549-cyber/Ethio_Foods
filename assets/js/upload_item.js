var search_box_on_admin=document.getElementById("search_box_on_admin");
var add_new=document.getElementById("add_new");
var inside_datalist=document.getElementById("inside_datalist");
var save=document.getElementById("save");
var remove=document.getElementById("delete");
var search_list;

function start() {
    inside_datalist.addEventListener("click",function(){
        if(search_list.length != 0 ){
           
        }
    },false);
}


window.addEventListener("load",start,false);