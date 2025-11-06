<?php
// create DB connection
$conn = mysqli_connect('localhost', 'root', '', 'crud_operations');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['add_students'])){
   $fname = mysqli_real_escape_string($conn, $_POST['f_name']);
   $lname = mysqli_real_escape_string($conn, $_POST['l_name']);
   $age   = mysqli_real_escape_string($conn, $_POST['age']);
    if($fname==""|| empty($fname)){
        header('Location: index.php?message= First Name is required');
        
    }
    else{
        $query = "INSERT INTO `students` (`first_name`,`last_name`,`age`) VALUES ('$fname','$lname','$age')";
        $result = mysqli_query($conn, $query);
        if(!$result){
            die("Query Failed: ".mysqli_error($conn));
        }
        else{
            header('Location: index.php?insert_msg= Student added successfully');
           
        }
    }
}
    ?>