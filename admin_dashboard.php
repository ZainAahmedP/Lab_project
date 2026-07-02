<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
include 'header.php';

$bookCount = 0;
$studentCount = 0;
$issuedCount = 0;

if ($result = $conn->query("SELECT COUNT(*) AS total FROM books")) {
    $bookCount = $result->fetch_assoc()['total'] ?? 0;
}
if ($result = $conn->query("SELECT COUNT(*) AS total FROM students")) {
    $studentCount = $result->fetch_assoc()['total'] ?? 0;
}
if ($result = $conn->query("SELECT COUNT(*) AS total FROM issued_books")) {
    $issuedCount = $result->fetch_assoc()['total'] ?? 0;
}
?>

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-slate-900">Library Admin Dashboard</h1>
        <p class="mt-3 text-lg text-gray-600">Manage books, students, and issue transactions from one place.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white rounded-3xl shadow p-6 border border-slate-100">
            <h2 class="text-xl font-semibold text-slate-900">Total Books</h2>
            <p class="mt-4 text-4xl font-bold text-indigo-600"><?php echo $bookCount; ?></p>
        </div>
        <div class="bg-white rounded-3xl shadow p-6 border border-slate-100">
            <h2 class="text-xl font-semibold text-slate-900">Registered Students</h2>
            <p class="mt-4 text-4xl font-bold text-emerald-600"><?php echo $studentCount; ?></p>
        </div>
        <div class="bg-white rounded-3xl shadow p-6 border border-slate-100">
            <h2 class="text-xl font-semibold text-slate-900">Issued Records</h2>
            <p class="mt-4 text-4xl font-bold text-slate-600"><?php echo $issuedCount; ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="admin_books.php" class="block bg-slate-950 text-white p-8 rounded-3xl shadow hover:bg-slate-900 transition">
            <h3 class="text-2xl font-bold">Manage Books</h3>
            <p class="mt-3 text-sm text-slate-300">Add, edit, and remove book records.</p>
        </a>
        <a href="issue_book.php" class="block bg-indigo-600 text-white p-8 rounded-3xl shadow hover:bg-indigo-700 transition">
            <h3 class="text-2xl font-bold">Issue Book</h3>
            <p class="mt-3 text-sm text-white/80">Assign a book to a registered student.</p>
        </a>
        <a href="return_book.php" class="block bg-emerald-600 text-white p-8 rounded-3xl shadow hover:bg-emerald-700 transition">
            <h3 class="text-2xl font-bold">Return Book</h3>
            <p class="mt-3 text-sm text-white/80">Process returned books and fine calculation.</p>
        </a>
        <a href="view_students.php" class="block bg-slate-100 text-slate-900 p-8 rounded-3xl shadow hover:bg-slate-200 transition">
            <h3 class="text-2xl font-bold">View Students</h3>
            <p class="mt-3 text-sm text-slate-600">Review student accounts and issued history.</p>
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>
