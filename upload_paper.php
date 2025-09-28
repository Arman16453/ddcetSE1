<?php
require_once 'includes/auth.php';
requireExpert();
require_once 'includes/db.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $year = $_POST['year'];
    $subject = $_POST['subject'];
    
    // Handle file upload
    if (isset($_FILES['paper']) && $_FILES['paper']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['paper'];
        $fileName = time() . '_' . basename($file['name']);
        $targetPath = 'uploads/' . $fileName;
        
        // Validate file type
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if ($fileType === 'pdf') {
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $stmt = $pdo->prepare("INSERT INTO previous_papers (title, year, subject, file_path, uploaded_by, uploaded_at) 
                                     VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$title, $year, $subject, $fileName, $_SESSION['user_id']]);
                $success = "Paper uploaded successfully!";
            } else {
                $error = "Failed to upload file.";
            }
        } else {
            $error = "Only PDF files are allowed.";
        }
    }
}
?>

<div class="max-w-4xl mx-auto">
    <!-- Upload Form -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-xl font-bold mb-4">Upload Previous Year Paper</h2>
        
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
                <label class="block text-sm font-medium text-gray-700">Paper Title</label>
                <input type="text" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Year</label>
                    <input type="number" name="year" required min="2000" max="<?php echo date('Y'); ?>" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Subject</label>
                    <input type="text" name="subject" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">PDF File</label>
                <input type="file" name="paper" required accept=".pdf" 
                       class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Upload Paper
            </button>
        </form>
    </div>

    <!-- List of Uploaded Papers -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Uploaded Papers</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Year</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Uploaded</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM previous_papers ORDER BY uploaded_at DESC");
                    while ($paper = $stmt->fetch()) {
                        echo "<tr>
                            <td class='px-6 py-4'>{$paper['title']}</td>
                            <td class='px-6 py-4'>{$paper['year']}</td>
                            <td class='px-6 py-4'>{$paper['subject']}</td>
                            <td class='px-6 py-4'>" . date('M d, Y', strtotime($paper['uploaded_at'])) . "</td>
                            <td class='px-6 py-4'>
                                <a href='uploads/{$paper['file_path']}' target='_blank' class='text-blue-500 hover:underline'>View</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
