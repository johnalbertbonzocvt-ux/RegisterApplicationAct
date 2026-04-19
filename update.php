<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE software_engineer_applicants 
            SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, 
                skills = :skills, experience_years = :experience_years, desired_position = :desired_position
            WHERE applicant_id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':first_name' => $_POST['first_name'],
        ':last_name' => $_POST['last_name'],
        ':email' => $_POST['email'],
        ':phone' => $_POST['phone'],
        ':skills' => $_POST['skills'],
        ':experience_years' => $_POST['experience_years'],
        ':desired_position' => $_POST['desired_position'],
        ':id' => $_POST['id']
    ]);

    header("Location: read.php");
    exit;
}
?>
