<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="system.css">

<script>

function validateForm(){

let name=document.forms["studentForm"]["name"].value;
let email=document.forms["studentForm"]["email"].value;
let mobile=document.forms["studentForm"]["mobile"].value;


if(name==""){
alert("Name is required");
return false;
}

if(email==""){
alert("Email is required");
return false;
}

if(mobile==""){
alert("Mobile is required");
return false;
}

return true;

}

</script>

</head>


<body>

<div class="container">

<h2>Add Student</h2>


<form name="studentForm" action="insert.php" method="POST" onsubmit="return validateForm()">


<input type="text" name="name" placeholder="Enter Name">

<input type="email" name="email" placeholder="Enter Email">

<input type="text" name="mobile" placeholder="Enter Mobile">

<input type="text" name="course" placeholder="Enter Course">


<button class="btn btn-add">Save Student</button>


</form>


</div>

</body>
</html>