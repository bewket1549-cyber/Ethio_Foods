<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Ethio_Foods_Admin_Login</title>
        <link rel="stylesheet" href="../assets/css/admin_login.css" type="text/css">
    </head>
    <body>
        <div class="full_page">
           <div class="header">
            <p>Ethiopian Food and Drink Menus Admin login</p>
           </div>
           <div class="form">
            <form action="../database/admin_signup_login.php" method="POST">
                <p><label for="">E-mail: </label><input type="email" id="email" name="email" required></p>
                <p><label for="">Password: </label><input type="password" id="password" name="password" minlength="6" maxlength="8" required></p>
                <p><span id="login_message"></span></p>
                <p><button type="submit" id="login" name="login">Login</button> <span><a href="admin_signup.php">Don't have an account? Sign up.</a></span></p>
            </form>
           </div>
        </div>
    </body>
</html>
<script src="../assets/js//admin_login.js" type="text/javascript"></script>
