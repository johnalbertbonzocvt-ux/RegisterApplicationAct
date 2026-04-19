<!DOCTYPE html>
<html>
<head>
  <title>Register Applicant</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
  <?php include 'navbar.php'; ?>

  <div class="flex-grow flex items-center justify-center p-8">
    <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-lg">
      <h2 class="text-2xl font-bold text-blue-600 mb-6 text-center">Register Applicant</h2>
      
      <form action="create.php" method="POST" class="space-y-4">
        <div>
          <label class="block text-gray-700">First Name</label>
          <input type="text" name="first_name" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
          <label class="block text-gray-700">Last Name</label>
          <input type="text" name="last_name" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
          <label class="block text-gray-700">Email</label>
          <input type="email" name="email" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
          <label class="block text-gray-700">Phone</label>
          <input type="text" name="phone" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
          <label class="block text-gray-700">Skills</label>
          <textarea name="skills" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400"></textarea>
        </div>

        <div>
          <label class="block text-gray-700">Years of Experience</label>
          <input type="number" name="experience_years" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
          <label class="block text-gray-700">Desired Position</label>
          <input type="text" name="desired_position" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
          Submit Application
        </button>
      </form>
    </div>
  </div>
</body>
</html>
    