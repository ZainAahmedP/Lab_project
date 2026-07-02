<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $title = $conn->real_escape_string(trim($_POST['title']));
    $author = $conn->real_escape_string(trim($_POST['author']));
    $category = $conn->real_escape_string(trim($_POST['category']));
    $isbn = $conn->real_escape_string(trim($_POST['isbn']));
    $copies = intval($_POST['copies']);
    $description = $conn->real_escape_string(trim($_POST['description']));

    // Check if ISBN already exists
    $checkStmt = $conn->prepare("SELECT id FROM books WHERE isbn = ?");
    $checkStmt->bind_param('s', $isbn);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        $message = 'Error: A book with this ISBN already exists.';
    } else {
        $stmt = $conn->prepare("INSERT INTO books (title, author, category, isbn, total_copies, copies_available, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssiiis', $title, $author, $category, $isbn, $copies, $copies, $description);
        if ($stmt->execute()) {
            $message = 'Book added successfully.';
        } else {
            $message = 'Failed to add book: ' . $stmt->error;
        }
        $stmt->close();
    }
    $checkStmt->close();
}

// Pagination setup
$booksPerPage = 10;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $booksPerPage;

// Get total books count
$countResult = $conn->query("SELECT COUNT(*) AS total FROM books");
$totalBooks = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalBooks / $booksPerPage);

// Get books for current page
$result = $conn->query("SELECT * FROM books ORDER BY title ASC LIMIT $booksPerPage OFFSET $offset");

include 'header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Book Inventory</h1>
            <p class="mt-2 text-gray-600">Add new titles and manage the library catalog.</p>
        </div>
        <a href="admin_dashboard.php" class="inline-flex items-center rounded-full bg-slate-900 px-5 py-3 text-white hover:bg-slate-800 transition">Back to Dashboard</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-4">
            <p class="text-sm text-indigo-600 font-semibold">Total Books</p>
            <p class="text-3xl font-bold text-indigo-900"><?php echo $totalBooks; ?></p>
        </div>
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4">
            <p class="text-sm text-emerald-600 font-semibold">Available</p>
            <p class="text-3xl font-bold text-emerald-900"><?php echo $conn->query("SELECT COUNT(*) AS count FROM books WHERE copies_available > 0")->fetch_assoc()['count']; ?></p>
        </div>
        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4">
            <p class="text-sm text-rose-600 font-semibold">Out of Stock</p>
            <p class="text-3xl font-bold text-rose-900"><?php echo $conn->query("SELECT COUNT(*) AS count FROM books WHERE copies_available = 0")->fetch_assoc()['count']; ?></p>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 mb-6"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">
        <div class="lg:col-span-1 bg-white rounded-3xl shadow border border-slate-100 p-6">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Add New Book</h2>
            <form method="POST" class="space-y-4">
                <div><label class="block text-sm font-semibold text-slate-700 mb-1">Title</label><input name="title" required class="w-full rounded-2xl border border-slate-300 px-4 py-3"/></div>
                <div><label class="block text-sm font-semibold text-slate-700 mb-1">Author</label><input name="author" required class="w-full rounded-2xl border border-slate-300 px-4 py-3"/></div>
                <div><label class="block text-sm font-semibold text-slate-700 mb-1">Category</label><input name="category" required class="w-full rounded-2xl border border-slate-300 px-4 py-3"/></div>
                <div><label class="block text-sm font-semibold text-slate-700 mb-1">ISBN</label><input name="isbn" required class="w-full rounded-2xl border border-slate-300 px-4 py-3"/></div>
                <div><label class="block text-sm font-semibold text-slate-700 mb-1">Copies</label><input type="number" name="copies" min="1" value="1" required class="w-full rounded-2xl border border-slate-300 px-4 py-3"/></div>
                <div><label class="block text-sm font-semibold text-slate-700 mb-1">Description</label><textarea name="description" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3"></textarea></div>
                <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-5 py-3 text-white font-bold hover:bg-indigo-700 transition">Add Book</button>
            </form>
        </div>
        <div class="lg:col-span-2 bg-white rounded-3xl shadow border border-slate-100 p-6 overflow-x-auto">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Current Catalog (Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>)</h2>
            <table class="min-w-full border-separate border-spacing-y-3">
                <thead>
                    <tr class="text-left text-sm text-slate-500 uppercase">
                        <th class="pb-3">Title</th>
                        <th class="pb-3">Author</th>
                        <th class="pb-3">Category</th>
                        <th class="pb-3">ISBN</th>
                        <th class="pb-3">Copies</th>
                        <th class="pb-3">Available</th>
                        <th class="pb-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($book = $result->fetch_assoc()): ?>
                        <tr class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-200 mb-2">
                            <td class="px-4 py-4 font-semibold text-slate-900"><?php echo htmlspecialchars($book['title']); ?></td>
                            <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($book['author']); ?></td>
                            <td class="px-4 py-4 text-slate-600"><?php echo htmlspecialchars($book['category']); ?></td>
                            <td class="px-4 py-4 text-slate-600 text-sm"><?php echo htmlspecialchars($book['isbn']); ?></td>
                            <td class="px-4 py-4 font-semibold text-slate-900"><?php echo $book['total_copies']; ?></td>
                            <td class="px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $book['copies_available'] > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'; ?>"><?php echo $book['copies_available']; ?>/<?php echo $book['total_copies']; ?></span></td>
                            <td class="px-4 py-4 space-x-2">
                                <a href="book_edit.php?id=<?php echo $book['id']; ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">Edit</a>
                                <a href="book_delete.php?id=<?php echo $book['id']; ?>" onclick="return confirm('Delete this book?');" class="text-rose-600 hover:text-rose-800 text-sm font-semibold">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="flex justify-center items-center gap-2 mt-8">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=1" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-sm font-semibold">First</a>
                        <a href="?page=<?php echo $currentPage - 1; ?>" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-sm font-semibold">← Prev</a>
                    <?php endif; ?>
                    
                    <?php 
                    $startPage = max(1, $currentPage - 2);
                    $endPage = min($totalPages, $currentPage + 2);
                    for ($i = $startPage; $i <= $endPage; $i++): 
                    ?>
                        <a href="?page=<?php echo $i; ?>" class="px-3 py-2 rounded-lg <?php echo $i === $currentPage ? 'bg-indigo-600 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100'; ?> transition text-sm font-semibold">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?php echo $currentPage + 1; ?>" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-sm font-semibold">Next →</a>
                        <a href="?page=<?php echo $totalPages; ?>" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-sm font-semibold">Last</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
