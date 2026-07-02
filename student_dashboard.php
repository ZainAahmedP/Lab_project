<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit();
}

$studentId = $_SESSION['student_id'] ?? null;
if (!$studentId) {
    $studentStmt = $conn->prepare('SELECT id FROM students WHERE user_id = ?');
    $studentStmt->bind_param('i', $_SESSION['user_id']);
    $studentStmt->execute();
    $studentResult = $studentStmt->get_result();
    $student = $studentResult->fetch_assoc();
    $studentId = $student['id'] ?? null;
    $studentStmt->close();
}

$issuedCount = 0;
if ($studentId) {
    $issuedStmt = $conn->prepare("SELECT COUNT(*) AS total FROM issued_books WHERE student_id = ? AND status = 'Issued'");
    $issuedStmt->bind_param('i', $studentId);
    $issuedStmt->execute();
    $result = $issuedStmt->get_result();
    $issuedCount = $result->fetch_assoc()['total'] ?? 0;
    $issuedStmt->close();
}

include 'header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-slate-900">Student Library Portal</h1>
        <p class="mt-3 text-lg text-gray-600">Search books and view your currently issued items.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="bg-white rounded-3xl shadow p-8 border border-slate-100">
            <h2 class="text-2xl font-bold text-slate-900">Search Books</h2>
            <p class="mt-3 text-gray-600">Find available books by title, author, or category.</p>
            <a href="student_search.php" class="mt-6 inline-flex items-center rounded-full bg-indigo-600 px-6 py-3 text-white hover:bg-indigo-700 transition">Search Now</a>
        </div>
        <div class="bg-white rounded-3xl shadow p-8 border border-slate-100">
            <h2 class="text-2xl font-bold text-slate-900">Issued Books</h2>
            <p class="mt-3 text-gray-600">You currently have <?php echo $issuedCount; ?> issued book(s).</p>
            <a href="student_issued.php" class="mt-6 inline-flex items-center rounded-full bg-emerald-600 px-6 py-3 text-white hover:bg-emerald-700 transition">View Issued</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
