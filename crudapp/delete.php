<?php include('dbcon.php'); ?>
<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];
$query = "DELETE FROM `students` WHERE id= ".$_GET['id'];
$result = mysqli_query($connection, $query);

if(!$result){
    die("Query Failed: ".mysqli_error($connection));
}
else{
    header('Location: index.php?message= Student deleted successfully');
    exit();
}

}
?>
