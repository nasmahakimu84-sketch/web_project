<?php include 'conn.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="post">
<label>First_Number</label>
<input type="text"name="first"><p>
<label>Mddle_Name</label>
<input type="text"name="midd"><p>
<label>Second_Name</label>
<input type="text"name="second"><p>
<button>send</button>
</form>

   <table border="1" cellpadding="8">
    
        <tr>
            <th>First_Number</th>
            <th>Middle_Name</th>
            <th>Second_Name</th>
            <th collspan="2">Action</th>
</tr>

    <?php while($row=mysqli_fetch_assoc($result)){?>
    <tr>
        <td><?= $row['first'];?></td>
          <td><?= $row['midd'];?></td>
            <td><?= $row['second'];?></td>
               <td><a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Una uhakika unataka kufuta?')">Delete</a>
               <td><a href="edit.php?id=<?php echo $row['id']; ?>">Update</a>
</td>
</tr>
<?php } ?>

</table>
</body>
</html>