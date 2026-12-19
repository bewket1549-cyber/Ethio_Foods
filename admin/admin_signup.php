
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
            <form id="adminSignupForm" action="../database/admin_signup_login.php" method="POST">
                <p><label for="">First Name: </label><input name="first_name" type="text" id="first_name" placeholder="Enter your first name" required autofocus></p>
                <p><label for="">Last Name: </label><input name="last_name" type="text" id="last_name" placeholder="Enter your last name" required></p>
                <p><label for="">Email: </label><input name="email" type="email" id="email" placeholder="example@domain.com" required></p>
                <p><label for="">Phone: </label><input name="phone" type="tel" id="phone" placeholder="+251-xxx-xxxxxx" required> <span id="phone_message"></span></p>
                <p><label for="">New Password: </label><input name="new_password" type="password" id="new_password" placeholder="Enter new password" minlength="6" maxlength="8" required><span id="new_password_message"></span></p>
                <p><label for="">Confirm Password: </label><input name="confirm_password" type="password" id="confirm_password" placeholder="Confirm password" minlength="6" maxlength="8" required><span id="confirm_password_message"></span></p>
                <p><button type="submit" name="signup" id="signup">Sign Up</button>   <span><a href="admin_login.php">Already have an account? back to login.</a></span></p>
            </form>
           </div>
        </div>
        
    </body>
</html>
<script src="../assets/js/admin_signup.js" type="text/javascript"></script>