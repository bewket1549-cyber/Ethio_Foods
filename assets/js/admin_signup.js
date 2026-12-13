

var phone_number,new_pass,confirm_pass,sign_up,phone_msg,phone,new_password_msg,confirm_password_msg,new_password,confirm_password;

function start(){

 phone_number=document.getElementById("phone");
 new_pass=document.getElementById("new_password");
 confirm_pass=document.getElementById("confirm_password");
 phone_msg=document.getElementById("phone_message");
 new_password_msg=document.getElementById("new_password_message");
 confirm_password_msg=document.getElementById("confirm_password_message");
 sign_up=document.getElementById("signup");

  sign_up.addEventListener("click",adminSignup,false);
    
}

function adminPhoneValidate(phone) {
    if(phone.trim() == ""){
        phone_msg.innerHTML="Phone number is required";
    }

    if(phone.length != 15){
        phone_msg.innerHTML="Phone number must be 15 chaarcters long.";
    }

    if(!phone.startsWith("+251-")){
        phone_msg.innerHTML="Phone number must be start with +251-";
    }

    let pattern="/^\+251-\d{3}-\d{6}$/";

    if(!phone.match(pattern)){
        phone_msg.innerHTML="Phone number must be in the format +251-xxx-xxxxxx";
    }

}

function adminPasswordValidate(new_password,confirm_password){
    if(new_password.trim() == ""){
        new_password_msg.innerHTML="New password is required";
    }

    if(confirm_password.trim() == ""){
        confirm_password_msg.innerHTML="Confirm password is required";
    }

    if(new_password != confirm_password){
        confirm_password_msg.innerHTML="Password do not match.";
    }
    
}

function adminSignup(event){

    event.preventDefault();

    phone=phone_number.value;
    new_password=new_pass.value;
    confirm_password=confirm_pass.value;
     adminPhoneValidate(phone);
     adminPasswordValidate(new_password,confirm_password);
}

window.addEventListener("load",start,false);
