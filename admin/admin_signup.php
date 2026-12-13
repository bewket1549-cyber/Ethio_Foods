
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Ethio_Foods_Admin_SignUp</title>
        <link rel="stylesheet" href="../assets/css/admin_signup.css" type="text/css">
    </head>
    <body>
        <div class="full_page">
           <div class="header">
            <p>Ethiopian Food and Drink Menus Admin login</p>
           </div>
           <div class="form">
            <form action="../database/configration.php" method="POST">
                <p><label for="">First Name: </label><input id="" type="text" id="first_name"></p>
                <p><label for="">Last Name: </label><input type="text" id="last_name"></p>
                <p><label for="">Email: </label><input type="email" id="email"></p>
                <p><label for="">Phone: </label><input type="tel" id="phone"></p>
                <p><label for="">New Password: </label><input type="text" id="new_password"></p>
                <p><label for="">Confirm Password: </label><input type="password" id="confirm_password"></p>
                <p><button type="submit" name="signup" id="signup">Sign Up</button>   <span><a href="admin_login.php">Already have an account? back to login.</a></span></p>
            </form>
            
           

           </div>
        </div>
    </body>
</html>
