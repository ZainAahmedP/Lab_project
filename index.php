<?php
include 'db.php';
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

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">ZainLibrary Management System</h1>
        <p class="mt-3 text-lg text-gray-500">A simple library system for admin and student workflows.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white rounded-3xl shadow border border-slate-100 p-8">
            <h2 class="text-xl font-semibold text-slate-900">Books</h2>
            <p class="mt-4 text-4xl font-bold text-indigo-600"><?php echo $bookCount; ?></p>
        </div>
        <div class="bg-white rounded-3xl shadow border border-slate-100 p-8">
            <h2 class="text-xl font-semibold text-slate-900">Students</h2>
            <p class="mt-4 text-4xl font-bold text-emerald-600"><?php echo $studentCount; ?></p>
        </div>
        <div class="bg-white rounded-3xl shadow border border-slate-100 p-8">
            <h2 class="text-xl font-semibold text-slate-900">Issued Records</h2>
            <p class="mt-4 text-4xl font-bold text-slate-900"><?php echo $issuedCount; ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-3xl shadow border border-slate-100 p-10">
            <h2 class="text-3xl font-bold text-slate-900">Library Features</h2>
            <ul class="mt-6 space-y-3 text-slate-600">
                <li>• Admin login and book management</li>
                <li>• Issue and return books with availability tracking</li>
                <li>• Student login, book search, and issued history</li>
                <li>• Fine calculation for late returns</li>
            </ul>
        </div>
        <div class="bg-slate-950 text-white rounded-3xl shadow border border-slate-800 p-10">
            <h2 class="text-3xl font-bold">Quick Start</h2>
            <p class="mt-4 text-slate-300">Use the login button to access the system. Admins can manage inventory; students can search books and view issued items.</p>
            <div class="mt-8 flex flex-col gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="admin_dashboard.php" class="rounded-2xl bg-indigo-600 px-5 py-3 text-center font-semibold hover:bg-indigo-700 transition">Go to Admin Dashboard</a>
                    <?php else: ?>
                        <a href="student_dashboard.php" class="rounded-2xl bg-emerald-600 px-5 py-3 text-center font-semibold hover:bg-emerald-700 transition">Go to Student Portal</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="rounded-2xl bg-indigo-600 px-5 py-3 text-center font-semibold hover:bg-indigo-700 transition">Login to Start</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
