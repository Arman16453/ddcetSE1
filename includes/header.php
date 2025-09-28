<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DDCET Prep Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between">
                <div class="flex space-x-7">
                    <div>
                        <a href="<?php echo isExpert() ? 'expert_dashboard.php' : 'student_dashboard.php'; ?>" class="flex items-center py-4">
                            <span class="font-semibold text-gray-500 text-lg">DDCET Prep Portal</span>
                        </a>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-gray-500">Welcome, <?php echo $_SESSION['name']; ?></span>
                    <a href="logout.php" class="py-2 px-4 bg-red-500 hover:bg-red-600 text-white rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container mx-auto p-6">
