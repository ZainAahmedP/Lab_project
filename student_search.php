<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit();
}

$searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';
$availability = isset($_GET['availability']) && in_array($_GET['availability'], ['all', 'available', 'unavailable']) ? $_GET['availability'] : 'all';
$sortOptions = ['title', 'author', 'category'];
$sort = isset($_GET['sort']) && in_array($_GET['sort'], $sortOptions) ? $_GET['sort'] : 'title';
$books = [];
$totalBooks = 0;
$availableCount = 0;
$unavailableCount = 0;

// Pagination setup
$booksPerPage = 12;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $booksPerPage;

$where = [];
if ($searchTerm !== '') {
    $safeTerm = $conn->real_escape_string($searchTerm);
    $where[] = "(title LIKE '%$safeTerm%' OR author LIKE '%$safeTerm%' OR category LIKE '%$safeTerm%')";
}
if ($availability === 'available') {
    $where[] = 'copies_available > 0';
} elseif ($availability === 'unavailable') {
    $where[] = 'copies_available = 0';
}
$whereSql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$countResult = $conn->query("SELECT COUNT(*) AS total FROM books $whereSql");
$totalBooks = $countResult ? intval($countResult->fetch_assoc()['total'] ?? 0) : 0;

$availableCountResult = $conn->query("SELECT COUNT(*) AS total FROM books" . (count($where) ? ' WHERE ' . implode(' AND ', $where) . ' AND copies_available > 0' : ' WHERE copies_available > 0'));
$availableCount = $availableCountResult ? intval($availableCountResult->fetch_assoc()['total'] ?? 0) : 0;
$unavailableCountResult = $conn->query("SELECT COUNT(*) AS total FROM books" . (count($where) ? ' WHERE ' . implode(' AND ', $where) . ' AND copies_available = 0' : ' WHERE copies_available = 0'));
$unavailableCount = $unavailableCountResult ? intval($unavailableCountResult->fetch_assoc()['total'] ?? 0) : 0;

$result = $conn->query("SELECT * FROM books $whereSql ORDER BY $sort ASC LIMIT $booksPerPage OFFSET $offset");
$books = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

$totalPages = $totalBooks > 0 ? ceil($totalBooks / $booksPerPage) : 1;

include 'header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900">Search Books</h1>
        <p class="mt-2 text-gray-600">Search by title, author, or category to find available books.</p>
    </div>

    <form method="GET" class="mb-8">
        <div class="grid gap-4 lg:grid-cols-[1.8fr_1fr_1fr_auto]">
            <input name="q" value="<?php echo htmlspecialchars($searchTerm); ?>" placeholder="Search by title, author, or category" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-600" />
            <select name="availability" class="rounded-2xl border border-slate-300 px-4 py-3 bg-white">
                <option value="all" <?php echo $availability === 'all' ? 'selected' : ''; ?>>All books</option>
                <option value="available" <?php echo $availability === 'available' ? 'selected' : ''; ?>>Available only</option>
                <option value="unavailable" <?php echo $availability === 'unavailable' ? 'selected' : ''; ?>>Unavailable only</option>
            </select>
            <select name="sort" class="rounded-2xl border border-slate-300 px-4 py-3 bg-white">
                <option value="title" <?php echo $sort === 'title' ? 'selected' : ''; ?>>Sort by title</option>
                <option value="author" <?php echo $sort === 'author' ? 'selected' : ''; ?>>Sort by author</option>
                <option value="category" <?php echo $sort === 'category' ? 'selected' : ''; ?>>Sort by category</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-3 text-white font-bold hover:bg-indigo-700 transition w-full">Search</button>
                <a href="student_search.php" class="rounded-2xl border border-slate-300 px-6 py-3 text-slate-700 hover:bg-slate-100 transition w-full text-center">Reset</a>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="rounded-3xl bg-slate-50 border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total results</p>
            <p class="mt-3 text-3xl font-bold text-slate-900"><?php echo $totalBooks; ?></p>
        </div>
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-5">
            <p class="text-sm text-emerald-600">Available</p>
            <p class="mt-3 text-3xl font-bold text-emerald-900"><?php echo $availableCount; ?></p>
        </div>
        <div class="rounded-3xl bg-rose-50 border border-rose-200 p-5">
            <p class="text-sm text-rose-600">Unavailable</p>
            <p class="mt-3 text-3xl font-bold text-rose-900"><?php echo $unavailableCount; ?></p>
        </div>
    </div>

    <?php if ($searchTerm && empty($books)): ?>
        <div class="rounded-3xl bg-amber-50 border border-amber-200 p-6 text-amber-800 text-center">
            <p class="font-semibold">No books found for "<?php echo htmlspecialchars($searchTerm); ?>"</p>
            <p class="text-sm mt-2">Try searching with different keywords or explore our full catalog.</p>
        </div>
    <?php endif; ?>

    <?php if ($searchTerm && empty($books)): ?>
        <div class="rounded-3xl bg-amber-50 border border-amber-200 p-6 text-amber-800 text-center">
            <p class="font-semibold">No books found for "<?php echo htmlspecialchars($searchTerm); ?>"</p>
            <p class="text-sm mt-2">Try searching with different keywords or explore our full catalog.</p>
        </div>
    <?php endif; ?>

    <?php if (!empty($books)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <?php foreach ($books as $book): ?>
                <div class="bg-white rounded-3xl shadow border border-slate-100 p-6 hover:shadow-lg transition flex flex-col">
                    <h2 class="text-lg font-bold text-slate-900 line-clamp-2"><?php echo htmlspecialchars($book['title']); ?></h2>
                    <p class="mt-2 text-sm text-slate-600 font-semibold">By <?php echo htmlspecialchars($book['author']); ?></p>
                    <div class="mt-3 space-y-2 text-sm text-slate-600">
                        <p><span class="font-semibold">Category:</span> <?php echo htmlspecialchars($book['category']); ?></p>
                        <p><span class="font-semibold">ISBN:</span> <?php echo htmlspecialchars($book['isbn']); ?></p>
                    </div>
                    <p class="mt-4 text-slate-700 text-sm line-clamp-3 flex-grow"><?php echo htmlspecialchars($book['description']); ?></p>
                    <div class="mt-6 pt-4 border-t border-slate-200">
                        <p class="text-sm font-semibold <?php echo $book['copies_available'] > 0 ? 'text-emerald-600' : 'text-rose-600'; ?>">
                            <?php echo $book['copies_available'] > 0 ? '✓ Available (' . $book['copies_available'] . ' copy/copies)' : '✗ Out of Stock'; ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="flex justify-center items-center gap-2 pb-8">
                <?php if ($currentPage > 1): ?>
                    <a href="?q=<?php echo urlencode($searchTerm); ?>&page=1" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-sm font-semibold">First</a>
                    <a href="?q=<?php echo urlencode($searchTerm); ?>&page=<?php echo $currentPage - 1; ?>" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-sm font-semibold">← Prev</a>
                <?php endif; ?>
                
                <?php 
                $startPage = max(1, $currentPage - 2);
                $endPage = min($totalPages, $currentPage + 2);
                for ($i = $startPage; $i <= $endPage; $i++): 
                ?>
                    <a href="?q=<?php echo urlencode($searchTerm); ?>&page=<?php echo $i; ?>" class="px-3 py-2 rounded-lg <?php echo $i === $currentPage ? 'bg-indigo-600 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100'; ?> transition text-sm font-semibold">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?q=<?php echo urlencode($searchTerm); ?>&page=<?php echo $currentPage + 1; ?>" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-sm font-semibold">Next →</a>
                    <a href="?q=<?php echo urlencode($searchTerm); ?>&page=<?php echo $totalPages; ?>" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition text-sm font-semibold">Last</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
