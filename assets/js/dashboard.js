
const all_items_box=document.getElementById("all_items_box"); 

function start(){
    const all_button=document.getElementById("all_button");
    const food_button=document.getElementById("food_button");
    const drink_button=document.getElementById("drink_button");

    all_button.addEventListener("click",function(){loadItems("All")});
    food_button.addEventListener("click",function(){loadItems("Eat")});
    drink_button.addEventListener("click",function(){loadItems("Drink")});
    
    loadItems("All");
}

async function loadItems(catagory) {
    const data=new FormData();

    data.append("catagory",catagory);

    try{
        const response=await fetch("database/load_items.php",
            {
            method: "POST",
            body: data
            }
        );

        if(!response.ok) {
            throw new Error("Server request failed");
        }

        const items=await response.json();
        displayItems(items);
    }

    catch(error){
        console.error(error);
        all_items_box.textContent="Unable to load items.";
    }
}

function displayItems(items) {
    all_items_box.replaceChildren();

    if(items.length === 0) {
        all_items_box.textContent="No items found.";
        return;
    }
items.forEach(function(item) {

    const box_pack=document.createElement("div");
    box_pack.className="box_pack";

    const left_box=document.createElement("div");
    left_box.className="left_box";

    const name_label=document.createElement("p");
    name_label.textContent="Name";
    const name=document.createElement("p");
    name.textContent=item.Name;
    const h1=document.createElement("hr");

    const Optional_name_label=document.createElement("p");
    Optional_name_label.textContent="Optional name";
    const Optional_name=document.createElement("p");
    Optional_name.textContent=item.Optional_Name;
    const h2=document.createElement("hr");

    const Eat_Drink_label=document.createElement("p");
    Eat_Drink_label.textContent="Eat/Drink";
    const Eat_Drink=document.createElement("p");
    Eat_Drink.textContent=item.Eat_Drink;
    const h3=document.createElement("hr");

    const Yetsom_yefsk_label=document.createElement("p");
    Yetsom_yefsk_label.textContent="Yetsom/yefsk";
    const Yetsom_yefsk=document.createElement("p");
    Yetsom_yefsk.textContent=item.Yethom_Yefsk;
    const h4=document.createElement("hr");

    const Abelal_Atetat_label=document.createElement("p");
    Abelal_Atetat_label.textContent="Abelal/Atetat";
    const Abelal_Atetat=document.createElement("p");
    Abelal_Atetat.textContent=item.Eat_Drink_way;

    left_box.append(name_label,name,h1,Optional_name_label,Optional_name,h2,Eat_Drink_label,
    Eat_Drink,h3,Yetsom_yefsk_label,Yetsom_yefsk,h4,Abelal_Atetat_label,Abelal_Atetat);

    const center_box=document.createElement("div");
    center_box.className="center_box";
    const img=document.createElement("img");
    img.className="center_dashboard_image";
    img.src=item.Image_path;

    center_box.append(img);

    const right_box=document.createElement("div");
    right_box.className="right_box";

    const Price_label=document.createElement("p");
    Price_label.textContent="Price";
    const Price=document.createElement("p");
    name.textContent=item.Price;
    const h5=document.createElement("hr");

    const Description_label=document.createElement("p");
    Description_label.textContent="Description";
    const Description=document.createElement("p");
    Description.textContent=item.Description;
    const h6=document.createElement("hr");

    const Video_link_label=document.createElement("p");
    Video_link_label.textContent="Abelat/Atetat Video link";
    const Video_link=document.createElement("p");
    Video_link.textContent=item.video_Link;

    right_box.append(Price_label,Price,h5,Description_label,Description,h6,Video_link_label,Video_link);
    
    const detail_information=document.createElement("p");
    detail_information.textContent="Detail information about the "+ item.Name;
    detail_information.className="detail_information";

    const h7=document.createElement("hr");
    h7.color="red";

    box_pack.append(left_box,center_box,right_box);
    all_items_box.append(box_pack,detail_information,h7);
})

}

window.addEventListener("load",start,false);