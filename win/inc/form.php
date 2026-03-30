<?php




$errors = [

    'firstnameError' => '',
    'lastnameError' => '',
    'emailError' => '',

];

$firstname = $lastname = $email = '';

if (isset($_POST['submit'])){

$firstname =     mysqli_real_escape_string($conn, $_POST['firstname']);
$lastname =      mysqli_real_escape_string($conn, $_POST['lastname']);
$email =         mysqli_real_escape_string($conn, $_POST['email']);



  
// تحقق الاسم الاول 
if(empty($firstname)){
$errors['firstnameError'] = 'يرجى ادخال الاسم الاول ';
   
}


// تتحقق الاسم الاخير 
if(empty($lastname)){

    $errors['lastnameError'] = 'يرجى ادخال الاسم الاخير ';
}


// تحقق الايميل 
if(empty($email)){

}if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
$errors['emailError'] = 'يرجى ادخال الايميل ';
  
}


// تحقق الاخطاء


if(!array_filter($errors)){



$sql = "INSERT INTO users(firstname, lastname, email)

 VALUES ('$firstname', '$lastname', '$email' )";


if(mysqli_query($conn, $sql)){

    header('Location: ' . $_SERVER['PHP_SELF']);
}else

{
    echo 'error' . mysqli__error($conn);
}

}

}



/*
$firstname =     mysqli_real_escape_string($conn, $_POST['firstname']);
$lastname =      mysqli_real_escape_string($conn, $_POST['lastname']);
$email =         mysqli_real_escape_string($conn, $_POST['email']);


$sql = "INSERT INTO users(firstname, lastname, email)

 VALUES ('$firstname', '$lastname', '$email' )";

 */

