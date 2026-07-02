<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: admin_books.php');
    exit();
}

$bookId = intval($_GET['id']);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string(trim($_POST['title']));
    $author = $conn->real_escape_string(trim($_POST['author']));
    $category = $conn->real_escape_string(trim($_POST['category']));
    $isbn = $conn->real_escape_string(trim($_POST['isbn']));
    $totalCopies = intval($_POST['total_copies']);
    $copiesAvailable = intval($_POST['copies_available']);
    $description = $conn->real_escape_string(trim($_POST['description']));

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, category=?, isbn=?, total_copies=?, copies_available=?, description=? WHERE id=?");
    $stmt->bind_param('sssiiisi', $title, $author, $category, $isbn, $totalCopies, $copiesAvailable, $description, $bookId);
    if ($stmt->execute()) {
        $message = 'Book updated successfully.';
    } else {
        $message = 'Unable to update the book.';
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param('i', $bookId);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();
$stmt->close();

if (!$book) {
    header('Location: admin_books.php');
    exit();
}

include 'header.php';
?>

<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Edit Book</h1>
            <p class="mt-2 text-gray-600">Update catalog details for the selected title.</p>
        </div>
        <a href="admin_books.php" class="rounded-full bg-slate-900 px-5 py-3 text-white hover:bg-slate-800 transition">Back to Catalog</a>
    </div>

    <?php if ($message): ?>
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 mb-6"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-3xl shadow border border-slate-100 p-8">
        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Title</label>
                    <input name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required class="w-full rounded-2xl border border-slate-300 px-4 py-3" />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Author</label>
                    <input name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required class="w-full rounded-2xl border border-slate-300 px-4 py-3" />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Category</label>
                    <input name="category" value="<?php echo htmlspecialchars($book['category']); ?>" required class="w-full rounded-2xl border border-slate-300 px-4 py-3" />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">ISBN</label>
                    <input name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>" required class="w-full rounded-2xl border border-slate-300 px-4 py-3" />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Total Copies</label>
                    <input type="number" name="total_copies" value="<?php echo intval($book['total_copies']); ?>" min="1" required class="w-full rounded-2xl border border-slate-300 px-4 py-3" />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Available Copies</label>
                    <input type="number" name="copies_available" value="<?php echo intval($book['copies_available']); ?>" min="0" required class="w-full rounded-2xl border border-slate-300 px-4 py-3" />
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="5" class="w-full rounded-2xl border border-slate-300 px-4 py-3"><?php echo htmlspecialchars($book['description']); ?></textarea>
            </div>
            <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-3 text-white font-bold hover:bg-indigo-700 transition">Save Changes</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
