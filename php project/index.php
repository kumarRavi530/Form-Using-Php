<?php
if(isset($_POST['name'])){
$server="localhost";
$username="root";
$password="";
$con=mysqli_connect($server,$username,$password);
if(!$con){
    die("connection to this database failed due to" . mysqli_connect_error());
}
// echo "success connecting to the db";
$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$desc = $_POST['desc'];
$sql="INSERT INTO `trip`.`trip` ( `Name`, `Age`, `Gender`, `Email`, `Phone`, `Other`, `Date`) VALUES ( '$name', '$age', '$gender', '$email', '$phone', '$desc', CURRENT_TIME());";
// echo $sql;
if($con->query($sql)==true){
    // echo "successfully inserted";
}else{
    echo "ERROR: $sql <br> $con->error";
}
$con->close();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to travel form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link  href="https://fonts.googleapis.com/css2?family=Bitcount+Prop+Single:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
</head>
<body> 
    <img class="im" src="image.jpg" alt="">
    <div class="container">
    <h1>welcome to travel form</h1>
    <p>
        Enter your details and submit this form to confirm your participation in the trip.
    </p>
    <form action="index.php" method ="post">
        <input type="text" name="name" id="name" placeholder="Enter your name">
        <input type="text" name="age" id="age" placeholder="Enter your age">
        <input type="text" name="gender" id="gender" placeholder="Enter your gender">
        <input type="email" name="email" id="email" placeholder="Enter your email">
        <input type="phone" name="phone" id="phone" placeholder="Enter your phone">
        <textarea name="desc" id="desc" cols="30" rows="10" placehoslde="Enter any other info"></textarea>
        <button class="btn">Submit</button>
        <!-- <button class="btn">Reset</button> -->
    </form>
</div>
<script src="index.js"></script>

</body>
</html>