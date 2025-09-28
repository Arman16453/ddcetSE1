<?php
require_once 'includes/auth.php';
requireStudent();
include 'includes/header.php';
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Mock Test Card -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Mock Test</h2>
        <p class="text-gray-600 mb-4">Practice with multiple choice questions to test your knowledge.</p>
        <a href="test.php" class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Start Test</a>
    </div>

    <!-- Previous Papers Card -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Previous Papers</h2>
        <p class="text-gray-600 mb-4">Access and download previous year question papers.</p>
        <a href="previous_papers.php" class="inline-block bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">View Papers</a>
    </div>

    <!-- Syllabus Card -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Syllabus</h2>
        <p class="text-gray-600 mb-4">View and download course syllabus documents.</p>
        <a href="view_syllabus.php" class="inline-block bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">View Syllabus</a>
    </div>

    <!-- Performance History Card -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">My Performance</h2>
        <p class="text-gray-600 mb-4">View your test results and progress.</p>
        <a href="performance.php" class="inline-block bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">View History</a>
    </div>
</div>

<!-- Recent Test Results -->
<div class="mt-8 bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-bold mb-4">Recent Test Results</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php
                require_once 'includes/db.php';
                $stmt = $pdo->prepare("SELECT * FROM submissions WHERE student_id = ? ORDER BY submitted_at DESC LIMIT 5");
                $stmt->execute([$_SESSION['user_id']]);
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                        <td class='px-6 py-4'>" . date('M d, Y', strtotime($row['submitted_at'])) . "</td>
                        <td class='px-6 py-4'>{$row['score']}%</td>
                        <td class='px-6 py-4'>
                            <a href='result.php?id={$row['id']}' class='text-blue-500 hover:underline'>View Details</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
