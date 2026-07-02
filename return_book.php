<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$message = '';
if (isset($_POST['issue_id']) && is_numeric($_POST['issue_id'])) {
    $issueId = intval($_POST['issue_id']);

    $stmt = $conn->prepare('SELECT ib.book_id, ib.due_date, ib.status, s.fine_per_day FROM issued_books ib JOIN students s ON ib.student_id = s.id WHERE ib.id = ?');
    $stmt->bind_param('i', $issueId);
    $stmt->execute();
    $result = $stmt->get_result();
    $issued = $result->fetch_assoc();
    $stmt->close();

    if ($issued && $issued['status'] === 'Issued') {
        $dueDate = new DateTime($issued['due_date']);
        $returnDate = new DateTime();
        $lateDays = 0;
        if ($returnDate > $dueDate) {
            $lateDays = $returnDate->diff($dueDate)->days;
        }
        $fine = $lateDays * floatval($issued['fine_per_day']);

        $conn->begin_transaction();
        $updateIssue = $conn->prepare('UPDATE issued_books SET status = ?, return_date = CURDATE(), fine_amount = ? WHERE id = ?');
        $status = 'Returned';
        $updateIssue->bind_param('sdi', $status, $fine, $issueId);
        $updateIssue->execute();

        $updateBook = $conn->prepare('UPDATE books SET copies_available = copies_available + 1 WHERE id = ?');
        $updateBook->bind_param('i', $issued['book_id']);
        $updateBook->execute();

        $conn->commit();
        $message = 'Book return processed. Fine: Rs. ' . number_format($fine, 2);
    } else {
        $message = 'This book is already returned or invalid record.';
    }
}

$issues = $conn->query('SELECT ib.id, b.title, u.name, ib.issue_date, ib.due_date, ib.status FROM issued_books ib JOIN books b ON ib.book_id = b.id JOIN students s ON ib.student_id = s.id JOIN users u ON s.user_id = u.id WHERE ib.status = "Issued" ORDER BY ib.issue_date DESC');
include 'header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900">Return Book</h1>
        <p class="mt-2 text-gray-600">Process returned books and calculate any overdue fines.</p>
    </div>

    <?php if ($message): ?>
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 mb-6"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-3xl shadow border border-slate-100 p-8 overflow-x-auto">
        <table class="w-full text-left border-separate border-spacing-y-3">
            <thead>
                <tr class="text-sm uppercase text-slate-500">
                    <th class="pb-3">Book</th>
                    <th class="pb-3">Student</th>
                    <th class="pb-3">Issued</th>
                    <th class="pb-3">Due</th>
                    <th class="pb-3">Status</th>
                    <th class="pb-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($issue = $issues->fetch_assoc()): ?>
                    <tr class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-200 mb-2">
                        <td class="px-4 py-4 font-semibold text-slate-900"><?php echo htmlspecialchars($issue['title']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($issue['name']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($issue['issue_date']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($issue['due_date']); ?></td>
                        <td class="px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold bg-indigo-100 text-indigo-800"><?php echo htmlspecialchars($issue['status']); ?></span></td>
                        <td class="px-4 py-4">
                            <form method="POST" class="inline">
                                <input type="hidden" name="issue_id" value="<?php echo $issue['id']; ?>" />
                                <button type="submit" class="rounded-full bg-emerald-600 px-4 py-2 text-white hover:bg-emerald-700 transition">Return</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
