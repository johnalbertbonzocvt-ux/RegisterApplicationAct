<?php
include 'db.php';

$id = $_GET['id'];
$sql = "DELETE FROM software_engineer_applicants WHERE applicant_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: read.php");
exit;
?>
