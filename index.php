<?php

include 'db.php';


$result=mysqli_query($conn,
"SELECT * FROM students ORDER BY id DESC");


?>


<!DOCTYPE html>
<html>

<head>

<title>Student Records</title>

<link rel="stylesheet" href="system.css">


<script>

function deleteStudent(id){

let confirmDelete=
confirm("Are you sure you want to delete this record?");

if(confirmDelete){

window.location="delete.php?id="+id;

}

}

</script>


</head>


<body>


<div class="container">


<h2>Student Records</h2>


<a href="add.php" class="btn btn-add">
Add Student
</a>


<table>


<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Course</th>
<th>Action</th>

</tr>


<?php while($row=mysqli_fetch_assoc($result)){ ?>


<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['name']; ?></td>

<td><?= $row['email']; ?></td>

<td><?= $row['mobile']; ?></td>

<td><?= $row['course']; ?></td>


<td>

<a class="btn btn-edit"
href="edit.php?id=<?=$row['id'];?>">
Edit
</a>


<button class="btn btn-delete"
onclick="deleteStudent(<?=$row['id'];?>)">
Delete
</button>


</td>


</tr>


<?php } ?>


</table>


</div>


</body>
</html>