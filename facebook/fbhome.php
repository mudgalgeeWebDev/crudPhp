<!DOCTYPE html>
<html>
<head>
    <title>Facebook Style Login Form</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,700">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
</head>
<body>

<div class="login-box">
    <h2>Facebook Login</h2>
    <form action="#" method="POST">
        <input type="text" name="Email" placeholder="Email or phone number" required>
        <input type="password" name="Password" placeholder="Password" required>
        
        <div>
            <input type="submit" name="submit" value="Login" class="logbtn" onclick="alert('Regsistration Done..')">
        </div>
        <a href="#">Forgotten password?</a>
   </form>
        <div>
            <button onclick="https://www.facebook.com/" class="createbtn"> <h6>Create new account</h6></button>
        </div>
 
</div>
    <p><b>Create a Page</b> for a celebrity, brand or business.</p>
</body>
</html>

<?php
include('connect.php');

if(isset( $_POST['submit']))
{
  
    $emails = $_POST['Email'];
    $passwords = $_POST['Password'];
 

    $varquery = mysqli_query($conn,"insert into db_facebook(email, password) value
                            ('$emails','$passwords')");
    
    $vardata = mysqli_query($conn,$varquery);

    if($vardata)
        {
        echo "Data inserted into Database";
    }
    else {
        echo "Failed Data from DB";
    }
}

?>