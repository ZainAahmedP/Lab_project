<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZainLibrary</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen justify-between">
<!-- Floating Back Button -->
<button onclick="history.back()" class="fixed top-4 left-4 z-50 bg-slate-800 hover:bg-indigo-600 text-indigo-300 hover:text-white px-3 py-1.5 rounded transition flex items-center gap-1 shadow-lg" title="Go Back">
    <span>←</span> Back
</button>
<nav class="bg-slate-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-4">
                <a href="index.php" class="text-2xl font-extrabold tracking-wider text-indigo-400">ZAIN<span class="text-white">LIBRARY</span></a>
                <a href="index.php" class="text-sm hover:text-indigo-300 transition">Home</a>
            </div>
            <div class="flex items-center space-x-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="admin_dashboard.php" class="bg-indigo-600 px-3 py-1.5 rounded text-sm hover:bg-indigo-500">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="student_dashboard.php" class="bg-emerald-600 px-3 py-1.5 rounded text-sm hover:bg-emerald-500">Student Portal</a>
                    <?php endif; ?>
                    <span class="text-gray-300 text-sm">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="logout.php" class="text-red-400 hover:text-red-300 text-sm transition">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="hover:text-indigo-300 transition">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="mb-auto">
