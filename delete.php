<?php
$conn = mysqli_connect("localhost","root","","form");
if(!$conn){
    die("Connection failed");
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']); // salama
    $query = "DELETE FROM students WHERE id = $id"; // badilisha students na table yako
    mysqli_query($conn, $query);
}

header("Location: index.php");
exit();
?>
