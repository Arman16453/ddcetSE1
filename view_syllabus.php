<?php
require_once 'includes/auth.php';
requireStudent();
require_once 'includes/db.php';
include 'includes/header.php';

// Get unique subjects for filter
$subjects = $pdo->query("SELECT DISTINCT subject FROM syllabus ORDER BY subject")->fetchAll(PDO::FETCH_COLUMN);

// Apply filter
$where = [];
$params = [];

if (isset($_GET['subject']) && $_GET['subject']) {
    $where[] = "subject = ?";
    $params[] = $_GET['subject'];
}

$sql = "SELECT * FROM syllabus";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY subject, uploaded_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$syllabuses = $stmt->fetchAll();
?>

<div class="max-w-6xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">Course Syllabus</h2>
            
            <!-- Subject Filter -->
            <form action="" method="GET" class="flex items-center space-x-4">
                <select name="subject" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?php echo $subject; ?>"
                                <?php if (isset($_GET['subject']) && $_GET['subject'] === $subject) echo 'selected'; ?>>
                            <?php echo $subject; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Filter
                </button>
            </form>
        </div>

        <!-- Syllabus Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($syllabuses as $syllabus): ?>
                <div class="border p-4 rounded-lg hover:shadow-md transition-shadow">
                    <h3 class="font-semibold text-lg mb-2"><?php echo $syllabus['title']; ?></h3>
                    <p class="text-sm text-gray-600 mb-2">Subject: <?php echo $syllabus['subject']; ?></p>
                    <?php if ($syllabus['description']): ?>
                        <p class="text-sm text-gray-600 mb-4"><?php echo $syllabus['description']; ?></p>
                    <?php endif; ?>
                    <div class="mt-4">
                        <a href="uploads/<?php echo $syllabus['file_path']; ?>" 
                           target="_blank"
                           class="inline-flex items-center text-blue-500 hover:text-blue-600">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 8V2H7v6H2l8 8 8-8h-5zM0 18h20v2H0v-2z"/>
                            </svg>
                            Download PDF
                        </a>
                    </div>
                    <p class="text-xs text-gray-500 mt-4">
                        Uploaded on <?php echo date('M d, Y', strtotime($syllabus['uploaded_at'])); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($syllabuses)): ?>
            <div class="text-center text-gray-600 py-8">
                No syllabus documents found.
                <?php if (isset($_GET['subject'])): ?>
                    <br>
                    <a href="view_syllabus.php" class="text-blue-500 hover:underline">View all subjects</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
