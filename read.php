<!DOCTYPE html>
<html>
<head>
  <title>Applicant List</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
  <?php include 'navbar.php'; ?>

  <div class="flex-grow flex items-center justify-center p-8">
    <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-4xl">
      <h2 class="text-2xl font-bold text-blue-600 mb-6 text-center">Applicant List</h2>

      <?php
      include 'db.php';
      $sql = "SELECT * FROM software_engineer_applicants";
      $stmt = $pdo->query($sql);
      ?>

      <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-blue-600 text-white">
          <tr>
            <th class="px-4 py-2">ID</th>
            <th class="px-4 py-2">Name</th>
            <th class="px-4 py-2">Email</th>
            <th class="px-4 py-2">Phone</th>
            <th class="px-4 py-2">Position</th>
            <th class="px-4 py-2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr class="border-b">
              <td class="px-4 py-2"><?php echo $row['applicant_id']; ?></td>
              <td class="px-4 py-2"><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
              <td class="px-4 py-2"><?php echo $row['email']; ?></td>
              <td class="px-4 py-2"><?php echo $row['phone']; ?></td>
              <td class="px-4 py-2"><?php echo $row['desired_position']; ?></td>
              <td class="px-4 py-2 space-x-2">
                <a href="edit.php?id=<?php echo $row['applicant_id']; ?>" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                <a href="delete.php?id=<?php echo $row['applicant_id']; ?>" class="bg-red-600 text-white px-3 py-1 rounded" onclick="return confirm('Delete this applicant?');">Delete</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
