<?php

include("db_connection.php");

$create_admin_register_table ="create table if not exists $dbname.$admin_register 
(First_Name varchar(15),Last_Name varchar(15),Email varchar(30) primary key,Phone varchar(15) unique,New_Password varchar(8),Confirm_Password varchar(8));";

if($conn->query($create_admin_register_table)) {
}

else {
    echo "Error occuriing while creating admin register table" .$conn->error;
}

if($_SERVER["REQUEST_METHOD"] == "POST") 
    {
    
      if(isset($_POST["signup"]))
         {
            $first_name=trim($_POST["first_name"]);
            $last_name=trim($_POST["last_name"]);
            $email=trim($_POST["email"]);
            $phone=trim($_POST["phone"]);
            $new_password=trim($_POST["new_password"]);
            $confirm_password= trim($_POST["confirm_password"]);

            $admin_register_sql="insert into $dbname.$admin_register (First_Name,Last_Name,Email,Phone,New_Password,Confirm_Password) values ('$first_name','$last_name','$email','$phone','$new_password','$confirm_password')";
      
                if($conn->query($admin_register_sql) === TRUE) {
                     echo "registered successfully";
                }
                else {
                    echo "Error: " .$admin_register_sql ."<br>" .$conn->error;
                }
        }

      if(isset($_POST["login"])) 
        {
        $admin_login_sql="select * from $dbname.$admin_register where Email='".trim($_POST["email"])."' and New_Password='".trim($_POST["password"])."'";
       
        $result=$conn->query($admin_login_sql);
        if($result && $result->num_rows > 0) 
            {
            session_start();
            $_SESSION["admin_email"]=trim($_POST["email"]);
            header("Location: ../admin/upload_item.php");
            exit();
        }
        
        else {  
            echo "Error " .$conn->error;
        }
        }
    }

else {
    echo "Form not submitted";
}
$conn->close();
?>