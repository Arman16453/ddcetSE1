<?php
require_once 'includes/auth.php';
requireExpert();
require_once 'includes/db.php';
include 'includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO questions (question, option1, option2, option3, option4, correct_option, subject) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['question'],
                $_POST['option1'],
                $_POST['option2'],
                $_POST['option3'],
                $_POST['option4'],
                $_POST['correct_option'],
                $_POST['subject']
            ]);
        } elseif ($_POST['action'] === 'delete' && isset($_POST['question_id'])) {
            $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
            $stmt->execute([$_POST['question_id']]);
        }
    }
}
?>

<div class="max-w-4xl mx-auto">
    <!-- Add Question Form -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-xl font-bold mb-4">Add New Question</h2>
        <form action="" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="add">
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Question</label>
                <textarea name="question" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" rows="3"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Option 1</label>
                    <input type="text" name="option1" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Option 2</label>
                    <input type="text" name="option2" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Option 3</label>
                    <input type="text" name="option3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Option 4</label>
                    <input type="text" name="option4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Correct Option</label>
                    <select name="correct_option" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="1">Option 1</option>
                        <option value="2">Option 2</option>
                        <option value="3">Option 3</option>
                        <option value="4">Option 4</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Subject</label>
                    <input type="text" name="subject" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Add Question
            </button>
        </form>
    </div>

    <!-- List of Questions -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Existing Questions</h2>
        <div class="space-y-4">
            <?php
            $stmt = $pdo->query("SELECT * FROM questions ORDER BY id DESC");
            while ($question = $stmt->fetch()) {
                echo "<div class='border p-4 rounded-lg'>
                    <div class='flex justify-between items-start'>
                        <div class='flex-1'>
                            <p class='font-medium'>{$question['question']}</p>
                            <div class='mt-2 grid grid-cols-2 gap-2 text-sm'>
                                <p>1. {$question['option1']}</p>
                                <p>2. {$question['option2']}</p>
                                <p>3. {$question['option3']}</p>
                                <p>4. {$question['option4']}</p>
                            </div>
                            <p class='mt-2 text-sm text-gray-600'>
                                Subject: {$question['subject']} | Correct Answer: Option {$question['correct_option']}
                            </p>
                        </div>
                        <form action='' method='POST' class='ml-4'>
                            <input type='hidden' name='action' value='delete'>
                            <input type='hidden' name='question_id' value='{$question['id']}'>
                            <button type='submit' class='text-red-500 hover:text-red-700'>Delete</button>
                        </form>
                    </div>
                </div>";
            }
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
