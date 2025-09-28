<?php
require_once 'includes/auth.php';
requireExpert();
include 'includes/header.php';
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Manage Questions Card -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Manage Questions</h2>
        <p class="text-gray-600 mb-4">Add, edit, or delete MCQ questions for mock tests.</p>
        <a href="add_question.php" class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Manage Questions</a>
    </div>

    <!-- Upload Papers Card -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Previous Papers</h2>
        <p class="text-gray-600 mb-4">Upload and manage previous year question papers.</p>
        <a href="upload_paper.php" class="inline-block bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Upload Papers</a>
    </div>

    <!-- Manage Syllabus Card -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Syllabus</h2>
        <p class="text-gray-600 mb-4">Upload and manage course syllabus documents.</p>
        <a href="manage_syllabus.php" class="inline-block bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Manage Syllabus</a>
    </div>

    <!-- Student Performance Card -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Student Performance</h2>
        <p class="text-gray-600 mb-4">View and export student test results.</p>
        <a href="view_submissions.php" class="inline-block bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">View Results</a>
    </div>
</div>

<!-- Recent Uploads -->
<div class="mt-8 bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-bold mb-4">Recent Paper Uploads</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Year</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Uploaded</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php
                require_once 'includes/db.php';
                $stmt = $pdo->prepare("SELECT * FROM previous_papers ORDER BY uploaded_at DESC LIMIT 5");
                $stmt->execute();
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                        <td class='px-6 py-4'>{$row['title']}</td>
                        <td class='px-6 py-4'>{$row['year']}</td>
                        <td class='px-6 py-4'>{$row['subject']}</td>
                        <td class='px-6 py-4'>" . date('M d, Y', strtotime($row['uploaded_at'])) . "</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
