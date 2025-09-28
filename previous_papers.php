<?php
require_once 'includes/auth.php';
requireStudent();
require_once 'includes/db.php';
include 'includes/header.php';

// Get unique years and subjects for filters
$years = $pdo->query("SELECT DISTINCT year FROM previous_papers ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);
$subjects = $pdo->query("SELECT DISTINCT subject FROM previous_papers ORDER BY subject")->fetchAll(PDO::FETCH_COLUMN);

// Apply filters
$where = [];
$params = [];

if (isset($_GET['year']) && $_GET['year']) {
    $where[] = "year = ?";
    $params[] = $_GET['year'];
}

if (isset($_GET['subject']) && $_GET['subject']) {
    $where[] = "subject = ?";
    $params[] = $_GET['subject'];
}

$sql = "SELECT * FROM previous_papers";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY year DESC, subject";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$papers = $stmt->fetchAll();
?>

<div class="max-w-6xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-6">Previous Year Papers</h2>

        <!-- Filters -->
        <form action="" method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Year</label>
                <select name="year" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All Years</option>
                    <?php foreach ($years as $year): ?>
                        <option value="<?php echo $year; ?>" 
                                <?php if (isset($_GET['year']) && $_GET['year'] == $year) echo 'selected'; ?>>
                            <?php echo $year; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Subject</label>
                <select name="subject" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?php echo $subject; ?>"
                                <?php if (isset($_GET['subject']) && $_GET['subject'] == $subject) echo 'selected'; ?>>
                            <?php echo $subject; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Apply Filters
                </button>
            </div>
        </form>

        <!-- Papers Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($papers as $paper): ?>
                <div class="border p-4 rounded-lg hover:shadow-md transition-shadow">
                    <h3 class="font-semibold mb-2"><?php echo $paper['title']; ?></h3>
                    <p class="text-sm text-gray-600 mb-2">
                        Year: <?php echo $paper['year']; ?><br>
                        Subject: <?php echo $paper['subject']; ?>
                    </p>
                    <div class="mt-4">
                        <a href="uploads/<?php echo $paper['file_path']; ?>" 
                           target="_blank"
                           class="inline-flex items-center text-blue-500 hover:text-blue-600">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 8V2H7v6H2l8 8 8-8h-5zM0 18h20v2H0v-2z"/>
                            </svg>
                            Download PDF
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($papers)): ?>
            <div class="text-center text-gray-600 py-8">
                No papers found matching your criteria.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
