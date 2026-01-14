<?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "UPDATE students 
    SET name='$name', email='$email', phone='$phone' 
    WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="post">
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br><br>
    <button type="submit" name="update">Update</button>
</form>

</body>
</html>

