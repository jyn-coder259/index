<?php
session_start();
$role = $_POST['role'] ?? "";

if(!isset($_SESSION['staff_id'])){
    header("Location: login.php");
    exit();
}

include("database.php");

$sql = "SELECT * FROM student";
 $run = mysqli_query($conn, $sql);

 if($run){
 
 echo "";
 }
 else{
    die(mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class= "container">
        <h1 style="text-align:center;background-color:lightblue; padding:20px;">Future Elites Academy Students Data</h1>
         <br>
         <a href="logout.php"  class="btn btn-primary">logout</a>
         <a href="form.php?" class="btn btn-primary">Register</a>
        <table class="table table-hover">
        <thead>
            <tr>
                <th>id</th>
                <th>name</th>
                <th>class</th>
                <th>date_registered</th>
                <th>actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while($row = mysqli_fetch_assoc( $run)){
             ?>  
             <tr>
               <td><?php echo $row['id']; ?></td>
               <td><?php echo $row['name']; ?></td>
               <td><?php echo $row['class']; ?></td>
               <td><?php echo $row['date_registered'];?></td>
               <td>
                  <?php if($_SESSION['role'] == 'admin' ){ ?>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class ="btn btn-success">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                <?php } ?>
              
               </td>
             </tr>
             
            <?php
            }
            ?>
        </tbody>
     </table>
    </div>
</body>
</html>
<?php

?>

