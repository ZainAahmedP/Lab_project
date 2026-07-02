<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = intval($_POST['student_id']);
    $bookId = intval($_POST['book_id']);
    $dueDate = date('Y-m-d', strtotime('+14 days'));

    $bookStmt = $conn->prepare('SELECT copies_available FROM books WHERE id = ?');
    $bookStmt->bind_param('i', $bookId);
    $bookStmt->execute();
    $bookResult = $bookStmt->get_result();
    $book = $bookResult->fetch_assoc();
    $bookStmt->close();

    if ($book && $book['copies_available'] > 0) {
        $issueStmt = $conn->prepare('INSERT INTO issued_books (student_id, book_id, issue_date, due_date, status) VALUES (?, ?, CURDATE(), ?, "Issued")');
        $issueStmt->bind_param('iis', $studentId, $bookId, $dueDate);
        if ($issueStmt->execute()) {
            $updateStmt = $conn->prepare('UPDATE books SET copies_available = copies_available - 1 WHERE id = ?');
            $updateStmt->bind_param('i', $bookId);
            $updateStmt->execute();
            $updateStmt->close();
            $message = 'Book issued successfully.';
        } else {
            $message = 'Failed to issue book.';
        }
        $issueStmt->close();
    } else {
        $message = 'Selected book is not available.';
    }
}

$students = $conn->query('SELECT s.id, u.name, u.email FROM students s JOIN users u ON s.user_id = u.id ORDER BY u.name ASC');
$books = $conn->query('SELECT id, title, copies_available FROM books ORDER BY title ASC');
include 'header.php';
?>

<div class="max-w-5xl mx-auto px-4 py-12">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900">Issue Book</h1>
        <p class="mt-2 text-gray-600">Assign a book to a student and track the due date.</p>
    </div>

    <?php if ($message): ?>
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 mb-6"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-3xl shadow border border-slate-100 p-8">
        <form method="POST" class="grid gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Student</label>
                <select name="student_id" required class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                    <option value="">Select student</option>
                    <?php while ($student = $students->fetch_assoc()): ?>
                        <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['name'] . ' (' . $student['email'] . ')'); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Book</label>
                <select name="book_id" required class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                    <option value="">Select book</option>
                    <?php while ($book = $books->fetch_assoc()): ?>
                        <option value="<?php echo $book['id']; ?>"><?php echo htmlspecialchars($book['title'] . ' (' . $book['copies_available'] . ' available)'); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-3 text-white font-bold hover:bg-indigo-700 transition">Issue Book</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
