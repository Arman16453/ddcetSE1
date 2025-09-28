<?php
require_once 'includes/auth.php';
requireStudent();
require_once 'includes/db.php';
include 'includes/header.php';

// Get all submissions for the student
$stmt = $pdo->prepare("SELECT * FROM submissions WHERE student_id = ? ORDER BY submitted_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$submissions = $stmt->fetchAll();

// Calculate average score
$total_score = 0;
$submission_count = count($submissions);
foreach ($submissions as $submission) {
    $total_score += $submission['score'];
}
$average_score = $submission_count > 0 ? $total_score / $submission_count : 0;
?>

<div class="max-w-6xl mx-auto">
    <!-- Performance Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-2">Average Score</h3>
            <p class="text-3xl font-bold text-blue-600"><?php echo round($average_score, 1); ?>%</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-2">Tests Taken</h3>
            <p class="text-3xl font-bold text-green-600"><?php echo $submission_count; ?></p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-2">Latest Score</h3>
            <p class="text-3xl font-bold text-purple-600">
                <?php echo $submission_count > 0 ? round($submissions[0]['score'], 1) . '%' : 'N/A'; ?>
            </p>
        </div>
    </div>

    <!-- Performance History -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-6">Test History</h2>

        <?php if ($submission_count > 0): ?>
            <!-- Score Graph -->
            <div class="mb-8">
                <canvas id="scoreChart" width="400" height="100"></canvas>
            </div>

            <!-- History Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Performance</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($submissions as $submission): ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <?php echo date('M d, Y H:i', strtotime($submission['submitted_at'])); ?>
                                </td>
                                <td class="px-6 py-4 font-semibold">
                                    <?php echo round($submission['score'], 1); ?>%
                                </td>
                                <td class="px-6 py-4">
                                    <?php
                                    if ($submission['score'] >= 90) echo '<span class="text-green-600">Excellent</span>';
                                    elseif ($submission['score'] >= 75) echo '<span class="text-blue-600">Good</span>';
                                    elseif ($submission['score'] >= 60) echo '<span class="text-yellow-600">Average</span>';
                                    else echo '<span class="text-red-600">Needs Improvement</span>';
                                    ?>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="result.php?id=<?php echo $submission['id']; ?>" 
                                       class="text-blue-500 hover:underline">View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center text-gray-600 py-8">
                You haven't taken any tests yet. 
                <a href="test.php" class="text-blue-500 hover:underline">Take your first test!</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($submission_count > 0): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const scores = <?php echo json_encode(array_reverse(array_map(function($s) { 
            return ['score' => $s['score'], 'date' => date('M d', strtotime($s['submitted_at']))]; 
        }, $submissions))); ?>;

        new Chart(document.getElementById('scoreChart'), {
            type: 'line',
            data: {
                labels: scores.map(s => s.date),
                datasets: [{
                    label: 'Test Scores',
                    data: scores.map(s => s.score),
                    borderColor: 'rgb(59, 130, 246)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    </script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
