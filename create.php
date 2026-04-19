<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO software_engineer_applicants 
            (first_name, last_name, email, phone, skills, experience_years, desired_position) 
            VALUES (:first_name, :last_name, :email, :phone, :skills, :experience_years, :desired_position)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':first_name' => $_POST['first_name'],
        ':last_name' => $_POST['last_name'],
        ':email' => $_POST['email'],
        ':phone' => $_POST['phone'],
        ':skills' => $_POST['skills'],
        ':experience_years' => $_POST['experience_years'],
        ':desired_position' => $_POST['desired_position']
    ]);

    // Redirect back to applicant list
    header("Location: read.php");
    exit;
}
?>
