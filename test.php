<?php
require_once 'includes/auth.php';
requireStudent();
require_once 'includes/db.php';
include 'includes/header.php';

// Get random questions
$stmt = $pdo->query("SELECT * FROM questions ORDER BY RAND() LIMIT 10");
$questions = $stmt->fetchAll();

// Store questions in session for validation
$_SESSION['test_questions'] = array_map(function($q) {
    return [
        'id' => $q['id'],
        'correct_option' => $q['correct_option']
    ];
}, $questions);
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">Mock Test</h2>
            <div id="timer" class="text-lg font-semibold text-blue-600">20:00</div>
        </div>

        <form id="testForm" action="result.php" method="POST">
            <div class="space-y-6">
                <?php foreach ($questions as $index => $question): ?>
                    <div class="p-4 border rounded-lg">
                        <p class="font-medium mb-4">
                            <?php echo ($index + 1) . ". " . $question['question']; ?>
                        </p>
                        <div class="space-y-2">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <label class="flex items-center space-x-2">
                                    <input type="radio" name="answers[<?php echo $question['id']; ?>]" 
                                           value="<?php echo $i; ?>" required
                                           class="h-4 w-4 text-blue-600 border-gray-300">
                                    <span><?php echo $question["option$i"]; ?></span>
                                </label>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-6 text-center">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Submit Test
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Timer functionality
let timeLeft = 20 * 60; // 20 minutes in seconds
const timerDisplay = document.getElementById('timer');
const testForm = document.getElementById('testForm');

const timer = setInterval(() => {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    
    if (timeLeft === 0) {
        clearInterval(timer);
        testForm.submit();
    }
    timeLeft--;
}, 1000);

// Prevent form resubmission
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>

<?php include 'includes/footer.php'; ?>
