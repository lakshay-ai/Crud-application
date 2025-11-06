<?php include 'header.php'; ?>
<?php include 'dbcon.php'; ?>

<?php 
// =====================
// FETCH OLD DATA
// =====================
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);   // prevent SQL injection
    
    $query = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Query Failed: " . mysqli_error($connection));
    } else {
        $row = mysqli_fetch_assoc($result);
    }
}
?>

<?php
// =====================
// UPDATE DATA
// =====================
if (isset($_POST['update_student'])) {

    if (isset($_GET['id_new'])) {
        $idnew = intval($_GET['id_new']);
    }

    $fname = $_POST['f_name'];
    $lname = $_POST['l_name'];
    $age   = $_POST['age'];

    $query = "UPDATE students 
              SET first_name='$fname', last_name='$lname', age='$age' 
              WHERE id = $idnew";

    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Query Failed: " . mysqli_error($connection));
    } else {
        header("Location: index.php?message=Update successful");
        exit;
    }
}
?>

<!-- FORM -->
<form action="update.php?id_new=<?php echo $id; ?>" method="post">
    <div>
        <label for="f_name">First Name</label>
        <input type="text" name="f_name" class="form-control" required 
               value="<?php echo $row['first_name']; ?>">
    </div>

    <div>
        <label for="l_name">Last Name</label>
        <input type="text" name="l_name" class="form-control" required 
               value="<?php echo $row['last_name']; ?>">
    </div>

    <div>
        <label for="age">Age</label>
        <input type="number" name="age" class="form-control" required 
               value="<?php echo $row['age']; ?>">
    </div>

    <button type="submit" class="btn btn-success" name="update_student">UPDATE</button>
</form>

<?php include 'footer.php'; ?>
