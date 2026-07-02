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

$stmt = $conn->prepare('SELECT ib.issue_date, ib.due_date, ib.return_date, ib.status, ib.fine_amount, b.title FROM issued_books ib JOIN books b ON ib.book_id = b.id WHERE ib.student_id = ? ORDER BY ib.issue_date DESC');
$stmt->bind_param('i', $studentId);
$stmt->execute();
$issuedBooks = $stmt->get_result();
$stmt->close();

include 'header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900">Your Issued Books</h1>
        <p class="mt-2 text-gray-600">Track books you have borrowed and view any fines.</p>
    </div>

    <div class="bg-white rounded-3xl shadow border border-slate-100 p-8 overflow-x-auto">
        <table class="w-full text-left border-separate border-spacing-y-3">
            <thead>
                <tr class="text-sm uppercase text-slate-500">
                    <th class="pb-3">Book</th>
                    <th class="pb-3">Issue Date</th>
                    <th class="pb-3">Due Date</th>
                    <th class="pb-3">Return Date</th>
                    <th class="pb-3">Status</th>
                    <th class="pb-3">Fine</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($issue = $issuedBooks->fetch_assoc()): ?>
                    <tr class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-200 mb-2">
                        <td class="px-4 py-4 font-semibold text-slate-900"><?php echo htmlspecialchars($issue['title']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($issue['issue_date']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($issue['due_date']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($issue['return_date'] ?: '-'); ?></td>
                        <td class="px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $issue['status'] === 'Issued' ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-100 text-emerald-800'; ?>"><?php echo htmlspecialchars($issue['status']); ?></span></td>
                        <td class="px-4 py-4 text-slate-700"><?php echo $issue['fine_amount'] ? 'Rs. ' . number_format($issue['fine_amount'], 2) : '-'; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
