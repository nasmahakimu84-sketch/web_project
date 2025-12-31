<?php

$conn = mysqli_connect("localhost","root","","form");
if(!$conn){
    die("Connection failed");
}

$id=$_GET['id'];

if(!isset($_GET['id']))
{
    die("fail");
}

$sql="SELECT * FROM students WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
     $fullname = $_POST['first'];
    $midd     = $_POST['midd'];
    $second   = $_POST['second'];

    $update = "UPDATE students 
           SET first='$fullname', midd='$midd', second='$second' 
           WHERE id=$id";

    if(mysqli_query($conn,$update))
    {
        header("location:index.php");
        exit;
    }
    else{
        echo"ERROR";
    }
}

?>
<form method="post">
<label>First_Number</label>
<input type="text"name="first"value=<?php echo $row['first'];?>><p>
<label>Mddle_Name</label>
<input type="text"name="midd"value=<?php echo $row['midd']; ?>><p>
<label>Second_Name</label>
<input type="text"name="second"value=<?php echo $row['second']; ?>><p>
<button type="submit" name="update">Update</button>

</form>