<?php
require_once 'includes/auth.php';
requireStudent();
require_once 'includes/db.php';
include 'includes/header.php';

$score = 0;
$total_questions = count($_SESSION['test_questions']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answers'])) {
    foreach ($_SESSION['test_questions'] as $question) {
        if (isset($_POST['answers'][$question['id']]) && 
            $_POST['answers'][$question['id']] == $question['correct_option']) {
            $score++;
        }
    }

    // Calculate percentage
    $percentage = ($score / $total_questions) * 100;

    // Save submission
    $stmt = $pdo->prepare("INSERT INTO submissions (student_id, score, submitted_at) VALUES (?, ?, NOW())");
    $stmt->execute([$_SESSION['user_id'], $percentage]);
    $submission_id = $pdo->lastInsertId();
} elseif (isset($_GET['id'])) {
    // View previous result
    $stmt = $pdo->prepare("SELECT * FROM submissions WHERE id = ? AND student_id = ?");
    $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
    $submission = $stmt->fetch();
    if ($submission) {
        $percentage = $submission['score'];
    } else {
        header('Location: student_dashboard.php');
        exit();
    }
}
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold mb-2">Test Results</h2>
            <div class="text-4xl font-bold text-blue-600 mb-2">
                <?php echo round($percentage, 1); ?>%
            </div>
            <p class="text-gray-600">
                <?php if (isset($score)) echo "You got $score out of $total_questions questions correct."; ?>
            </p>
        </div>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answers'])): ?>
            <div class="space-y-6">
                <?php
                foreach ($_SESSION['test_questions'] as $question) {
                    $stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
                    $stmt->execute([$question['id']]);
                    $q = $stmt->fetch();
                    
                    $user_answer = $_POST['answers'][$question['id']] ?? null;
                    $is_correct = $user_answer == $question['correct_option'];
                    ?>
                    <div class="p-4 border rounded-lg <?php echo $is_correct ? 'bg-green-50' : 'bg-red-50'; ?>">
                        <p class="font-medium mb-4"><?php echo $q['question']; ?></p>
                        <div class="space-y-2">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <div class="flex items-center space-x-2">
                                    <span class="<?php
                                        if ($i == $question['correct_option']) echo 'text-green-600 font-semibold';
                                        elseif ($i == $user_answer) echo 'text-red-600';
                                    ?>">
                                        <?php echo $q["option$i"]; ?>
                                        <?php
                                        if ($i == $question['correct_option']) echo ' ✓';
                                        elseif ($i == $user_answer) echo ' ✗';
                                        ?>
                                    </span>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="mt-6 text-center">
            <a href="student_dashboard.php" class="inline-block bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                Return to Dashboard
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
