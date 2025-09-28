<?php
require_once 'includes/auth.php';
requireExpert();
require_once 'includes/db.php';
include 'includes/header.php';

// Create syllabus table if it doesn't exist
$pdo->exec("
    CREATE TABLE IF NOT EXISTS syllabus (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        subject VARCHAR(100),
        description TEXT,
        file_path VARCHAR(255),
        uploaded_by INT,
        uploaded_at DATETIME
    )
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    
    // Handle file upload
    if (isset($_FILES['syllabus']) && $_FILES['syllabus']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['syllabus'];
        $fileName = 'syllabus_' . time() . '_' . basename($file['name']);
        $targetPath = 'uploads/' . $fileName;
        
        // Validate file type
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if ($fileType === 'pdf') {
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $stmt = $pdo->prepare("INSERT INTO syllabus (title, subject, description, file_path, uploaded_by, uploaded_at) 
                                     VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$title, $subject, $description, $fileName, $_SESSION['user_id']]);
                $success = "Syllabus uploaded successfully!";
            } else {
                $error = "Failed to upload file.";
            }
        } else {
            $error = "Only PDF files are allowed.";
        }
    }

    // Handle deletion
    if (isset($_POST['delete_id'])) {
        $stmt = $pdo->prepare("SELECT file_path FROM syllabus WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
        $file = $stmt->fetch();
        
        if ($file && file_exists('uploads/' . $file['file_path'])) {
            unlink('uploads/' . $file['file_path']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM syllabus WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
        $success = "Syllabus deleted successfully!";
    }
}
?>

<div class="max-w-4xl mx-auto">
    <!-- Upload Form -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-xl font-bold mb-4">Upload Syllabus</h2>
        
        <?php if (isset($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Subject</label>
                <input type="text" name="subject" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">PDF File</label>
                <input type="file" name="syllabus" required accept=".pdf" 
                       class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Upload Syllabus
            </button>
        </form>
    </div>

    <!-- List of Uploaded Syllabus -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Uploaded Syllabus</h2>
        <div class="space-y-4">
            <?php
            $stmt = $pdo->query("SELECT s.*, u.name as uploaded_by_name 
                                FROM syllabus s 
                                LEFT JOIN users u ON s.uploaded_by = u.id 
                                ORDER BY s.uploaded_at DESC");
            while ($syllabus = $stmt->fetch()): ?>
                <div class="border p-4 rounded-lg">
                    <div class="flex justify-between">
                        <div>
                            <h3 class="font-semibold"><?php echo $syllabus['title']; ?></h3>
                            <p class="text-sm text-gray-600">Subject: <?php echo $syllabus['subject']; ?></p>
                            <?php if ($syllabus['description']): ?>
                                <p class="text-sm mt-2"><?php echo $syllabus['description']; ?></p>
                            <?php endif; ?>
                            <p class="text-xs text-gray-500 mt-2">
                                Uploaded by <?php echo $syllabus['uploaded_by_name']; ?> 
                                on <?php echo date('M d, Y', strtotime($syllabus['uploaded_at'])); ?>
                            </p>
                        </div>
                        <div class="flex items-start space-x-4">
                            <a href="uploads/<?php echo $syllabus['file_path']; ?>" 
                               target="_blank"
                               class="text-blue-500 hover:text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            <form action="" method="POST" class="inline">
                                <input type="hidden" name="delete_id" value="<?php echo $syllabus['id']; ?>">
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this syllabus?')"
                                        class="text-red-500 hover:text-red-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            <?php if ($stmt->rowCount() === 0): ?>
                <div class="text-center text-gray-600 py-8">
                    No syllabus documents uploaded yet.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
