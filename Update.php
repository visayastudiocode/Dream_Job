<?php
include 'DB_config.php';

$id = $_GET['id'];

// FETCH CURRENT DATA
$stmt = $conn->prepare("SELECT * FROM software_engineers WHERE id = :id");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// UPDATE
if(isset($_POST['update'])) {
    $sql = "UPDATE software_engineers SET 
        first_name = :fname,
        last_name = :lname,
        email = :email
        WHERE id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':fname' => $_POST['first_name'],
        ':lname' => $_POST['last_name'],
        ':email' => $_POST['email'],
        ':id' => $id
    ]);

    header("Location: index.php?msg=updated");
}
?>

<form method="POST">
    <input type="text" name="first_name" value="<?= $row['first_name'] ?>">
    <input type="text" name="last_name" value="<?= $row['last_name'] ?>">
    <input type="email" name="email" value="<?= $row['email'] ?>">
    <button name="update">Update</button>
</form>