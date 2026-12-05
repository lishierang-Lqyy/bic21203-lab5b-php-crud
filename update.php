<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_matric = $_POST['old_matric'];
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET matric='$matric', name='$name', role='$role' WHERE matric='$old_matric'";
    if ($conn->query($sql) === TRUE) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $sql = "SELECT * FROM users WHERE matric='$matric'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="old_matric" value="<?php echo $row['matric']; ?>">
        Matric <input type="text" name="matric" value="<?php echo $row['matric']; ?>" required><br>
        Name <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>
        Access Level <input type="text" name="role" value="<?php echo $row['role']; ?>" required><br>
        <input type="submit" value="Update">
        <a href="read.php">Cancel</a>
    </form>
</body>
</html>
