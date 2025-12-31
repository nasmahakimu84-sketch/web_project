<?php
$conn = mysqli_connect("localhost","root","","form");
if(!$conn){
    die("connection failed");
}

if(isset($_POST['first'], $_POST['midd'], $_POST['second'])){

    $fullname = $_POST['first'];
    $midd     = $_POST['midd'];
    $second   = $_POST['second'];

    $sql = "INSERT INTO students(`first`,`midd`,`second`)
            VALUES('$fullname','$midd','$second')";

    if(mysqli_query($conn,$sql)){
        echo "Umetuma kwenda kwenye database ✅";
        header("location:index.php");
    }else{
        echo "ERROR: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn,"SELECT * FROM students");
?>
