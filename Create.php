<?php
include 'DB_config.php';

if(isset($_POST['submit'])) {
    $sql = "INSERT INTO software_engineers 
    (first_name, last_name, email, programming_language, experience_level, specialization, years_of_experience)
    VALUES (:fname, :lname, :email, :pl, :exp, :spec, :years)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':fname' => $_POST['first_name'],
        ':lname' => $_POST['last_name'],
        ':email' => $_POST['email'],
        ':pl' => $_POST['programming_language'],
        ':exp' => $_POST['experience_level'],
        ':spec' => $_POST['specialization'],
        ':years' => $_POST['years_of_experience']
    ]);

    header("Location: index.php?msg=added");
}
?>

<form method="POST">
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="programming_language" placeholder="Language">
    <input type="text" name="experience_level" placeholder="Level">
    <input type="text" name="specialization" placeholder="Specialization">
    <input type="number" name="years_of_experience" placeholder="Years">
    <button name="submit">Add</button>
</form>