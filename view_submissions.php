<?php
require_once 'includes/auth.php';
requireExpert();
require_once 'includes/db.php';
include 'includes/header.php';

// Export functionality
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="student_submissions.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Student Name', 'Email', 'Score', 'Date']);
    
    $stmt = $pdo->query("
        SELECT users.name, users.email, submissions.score, submissions.submitted_at 
        FROM submissions 
        JOIN users ON submissions.student_id = users.id 
        ORDER BY submissions.submitted_at DESC
    ");
    
    while ($row = $stmt->fetch()) {
        fputcsv($output, [
            $row['name'],
            $row['email'],
            $row['score'],
            $row['submitted_at']
        ]);
    }
    
    fclose($output);
    exit();
}

// Get submissions with student details
$stmt = $pdo->query("
    SELECT 
        users.name, 
        users.email, 
        submissions.score, 
        submissions.submitted_at,
        (SELECT COUNT(*) FROM submissions s2 WHERE s2.student_id = submissions.student_id) as attempt_count,
        (SELECT AVG(score) FROM submissions s3 WHERE s3.student_id = submissions.student_id) as avg_score
    FROM submissions 
    JOIN users ON submissions.student_id = users.id 
    ORDER BY submissions.submitted_at DESC
");
$submissions = $stmt->fetchAll();
?>

<div class="max-w-6xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">Student Submissions</h2>
            <a href="?export=1" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Export CSV
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Attempts</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Average Score</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($submissions as $submission): ?>
                        <tr>
                            <td class="px-6 py-4"><?php echo $submission['name']; ?></td>
                            <td class="px-6 py-4"><?php echo $submission['email']; ?></td>
                            <td class="px-6 py-4">
                                <span class="font-semibold <?php
                                    if ($submission['score'] >= 90) echo 'text-green-600';
                                    elseif ($submission['score'] >= 75) echo 'text-blue-600';
                                    elseif ($submission['score'] >= 60) echo 'text-yellow-600';
                                    else echo 'text-red-600';
                                ?>">
                                    <?php echo round($submission['score'], 1); ?>%
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <?php echo date('M d, Y H:i', strtotime($submission['submitted_at'])); ?>
                            </td>
                            <td class="px-6 py-4"><?php echo $submission['attempt_count']; ?></td>
                            <td class="px-6 py-4"><?php echo round($submission['avg_score'], 1); ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (empty($submissions)): ?>
            <div class="text-center text-gray-600 py-8">
                No submissions found.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
