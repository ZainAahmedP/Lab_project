<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$students = $conn->query('SELECT s.id, u.name, u.email, s.phone, s.fine_per_day FROM students s JOIN users u ON s.user_id = u.id ORDER BY u.name ASC');
include 'header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900">Registered Students</h1>
        <p class="mt-2 text-gray-600">View students and their issued book history.</p>
    </div>

    <div class="bg-white rounded-3xl shadow border border-slate-100 p-8 overflow-x-auto">
        <table class="w-full text-left border-separate border-spacing-y-3">
            <thead>
                <tr class="text-sm uppercase text-slate-500">
                    <th class="pb-3">Name</th>
                    <th class="pb-3">Email</th>
                    <th class="pb-3">Phone</th>
                    <th class="pb-3">Fine/Day</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($student = $students->fetch_assoc()): ?>
                    <tr class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-200 mb-2">
                        <td class="px-4 py-4 font-semibold text-slate-900"><?php echo htmlspecialchars($student['name']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($student['email']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($student['phone']); ?></td>
                        <td class="px-4 py-4 text-slate-600"><?php echo number_format($student['fine_per_day'], 2); ?> Rs.</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
