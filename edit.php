<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM software_engineer_applicants WHERE applicant_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Applicant</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
  <?php include 'navbar.php'; ?>

  <div class="flex-grow flex items-center justify-center p-8">
    <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-lg">
      <h2 class="text-2xl font-bold text-blue-600 mb-6 text-center">Edit Applicant</h2>

      <form action="update.php" method="POST" class="space-y-4">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($applicant['applicant_id']); ?>">

        <div>
          <label class="block text-gray-700">First Name</label>
          <input type="text" name="first_name" value="<?php echo htmlspecialchars($applicant['first_name']); ?>" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div>
          <label class="block text-gray-700">Last Name</label>
          <input type="text" name="last_name" value="<?php echo htmlspecialchars($applicant['last_name']); ?>" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div>
          <label class="block text-gray-700">Email</label>
          <input type="email" name="email" value="<?php echo htmlspecialchars($applicant['email']); ?>" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div>
          <label class="block text-gray-700">Phone</label>
          <input type="text" name="phone" value="<?php echo htmlspecialchars($applicant['phone']); ?>" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div>
          <label class="block text-gray-700">Skills</label>
          <textarea name="skills" class="w-full px-3 py-2 border rounded-lg"><?php echo htmlspecialchars($applicant['skills']); ?></textarea>
        </div>

        <div>
          <label class="block text-gray-700">Years of Experience</label>
          <input type="number" name="experience_years" value="<?php echo htmlspecialchars($applicant['experience_years']); ?>" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div>
          <label class="block text-gray-700">Desired Position</label>
          <input type="text" name="desired_position" value="<?php echo htmlspecialchars($applicant['desired_position']); ?>" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
          Update Applicant
        </button>
      </form>
    </div>
  </div>
</body>
</html>
