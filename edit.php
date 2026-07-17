<?php

include 'db.php';


$id=$_GET['id'];


$result=mysqli_query($conn,
"SELECT * FROM students WHERE id=$id");


$row=mysqli_fetch_assoc($result);


?>


<form action="update.php" method="POST">


<input type="hidden" name="id"
value="<?=$row['id']?>">


<input type="text" name="name"
value="<?=$row['name']?>">


<input type="email" name="email"
value="<?=$row['email']?>">


<input type="text" name="mobile"
value="<?=$row['mobile']?>">


<input type="text" name="course"
value="<?=$row['course']?>">


<button class="btn btn-edit">
Update
</button>


</form>