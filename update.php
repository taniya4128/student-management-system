<?php

include 'db.php';


$id=$_POST['id'];
$name=$_POST['name'];
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$course=$_POST['course'];


$sql="UPDATE students SET

name='$name',
email='$email',
mobile='$mobile',
course='$course'

WHERE id=$id";


mysqli_query($conn,$sql);


header("location:index.php");


?>