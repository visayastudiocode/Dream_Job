<?php
$msg = $_GET['msg'] ?? "";
?>

<h2>Dream Job - Software Engineer System</h2>

<?php if($msg == "added") echo "✅ Data Added<br>"; ?>
<?php if($msg == "updated") echo "✏️ Data Updated<br>"; ?>
<?php if($msg == "deleted") echo "❌ Data Deleted<br>"; ?>

<a href="create.php">Add New Engineer</a>

<?php include 'read.php'; ?>