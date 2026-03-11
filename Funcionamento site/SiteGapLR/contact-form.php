<?php
// ADD YOUR INFOMATION HERE
$recipient = "geral@gaplr.com";
$successPage = "index.html";

// NO NEED TO EDIT ANYTHING BELOW THIS LINE =====================//


//import form information
$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];


$name=stripslashes($name);
$email=stripslashes($email);
$subject=stripslashes($subject);
$message=stripslashes($message);
$message= "Name: $name, \n\n Message: $message";

/*
Simple form validation
check to see if an email and message were entered
*/
//if no message entered and no email entered print an error
if (empty($message) && empty($email)){
print "O endereço de e-mail e mensagem são campos obrigatórios. <br>Por favor, preencha os campos em falta.";
}
//if no message entered send print an error
elseif (empty($message)){
print "A mensagem é um campo obrigatório.<br>Por favor, preencha o campo de mensagem.<br>";
}
//if no email entered send print an error
elseif (empty($email)){
print "A endereço de e-mail é um campo obrigatório.<br>Por favor, preencha o campo de endereço de e-mail.<br>";
}
//if the form has both an email and a message
else {

//mail the form contents
mail( "$recipient", "$subject", "$message", "From: $email" );
header("Location: $successPage");
}

?>