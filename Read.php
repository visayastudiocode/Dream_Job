<?php
include 'DB_config.php';

$stmt = $conn->query("SELECT * FROM software_engineers");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Language</th>
    <th>Action</th>
</tr>

<?php foreach($data as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['first_name']." ".$row['last_name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['programming_language'] ?></td>
    <td>
        <a href="update.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>