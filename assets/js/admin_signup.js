

var phone_number,new_pass,confirm_pass,phone_msg,
confirm_password_msg,new_password,confirm_password,sign_up,phone;

function start(){

 phone_number=document.getElementById("phone");
 phone_msg=document.getElementById("phone_message");
 new_pass=document.getElementById("new_password");
 confirm_pass=document.getElementById("confirm_password");
 confirm_password_msg=document.getElementById("confirm_password_message");
 sign_up=document.getElementById("signup");

 let form=document.getElementById("adminSignupForm");

 form.addEventListener("submit",function(event) {

    phone=phone_number.value;
    new_password=new_pass.value;
    confirm_password=confirm_pass.value;

     adminPhoneValidate(phone);
     adminPasswordValidate(new_password,confirm_password);

     if(phone_msg.innerHTML !== "" || confirm_password_msg.innerHTML !== "") {
        event.preventDefault();  //prevent action
     }
 });
    
}

function adminPhoneValidate(p) {

    let pattern=/^\+251-\d{3}-\d{6}$/; 

    phone_msg.innerHTML="";

    if(!p.startsWith("+251-")){
        phone_msg.innerHTML="Phone number must be start with +251-";
    }

    else if(!p.match(pattern)){
        phone_msg.innerHTML="Phone number must be in the format +251-xxx-xxxxxx";
    }

}

function adminPasswordValidate(np,cp){

    confirm_password_msg.innerHTML = "";

    if(np != cp){
        confirm_password_msg.innerHTML="Password do not match";
    }

}


window.addEventListener("load",start,false);
