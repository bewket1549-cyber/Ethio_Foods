<?php
include("includes/header.php");
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Ethio_Foods_Contact</title>
        <link rel="stylesheet" href="assets/css/header.css" type="text/css">
        <link rel="stylesheet" href="assets/css/contact.css" type="text/css">
        <link rel="stylesheet" href="assets/css/footer.css" type="text/css">
    </head>
    <body>
        <div class="contact_information">
            <div>
                <p id="command">Write your feedback about this website</p>
            <form action="">
                <p><label for="">Name: <input type="text" placeholder="Enter your full name"></label></p>
                <p></p><label for="">Email: <input type="email" placeholder="someone@example.com"></label></p>
                <p></p><label for="">Phone: <input type="tel" placeholder="(+xxx) xxx-xxxxxx"></label></p>
                <p></p><label for="">Feedback: <textarea name="" id="" rows="4" cols="100">Enter your feedback.</textarea></label></p>
                <label for=""><button id="send">Send</button></label>
            </form>
            </div>
            <div id="contact_address">
                <p>Contacts</p>
                <p>Email: <a class="contact_anchor" href="mailto:bdemo000@gmail.com">bdemo000@gmail.com</a></p>
                <p>Telegram: <a class="contact_anchor" href="https://t.me/notmysim">@notmysim</a></p>
                <p>Phone: <a class="contact_anchor" href="+251950058749">+251950058749</a></p>
                <p>Address: Ethiopia</p>
            </div>
        </div>
        
    </body>
</html>
<?php
include("includes/footer.php");
?>