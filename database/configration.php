<?php

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["signup"])) 
    {

      $first_name=$_POST["first_name"];
      $last_name=$_POST["last_name"];
      $email=$_POST["email"];
      $phone=$_POST["phone"];
      $new_password=$_POST["new_password"];
      $confirm_password= $_POST["confirm_password"];

      

    }

else {
    echo "Form not submitted";
}

?>