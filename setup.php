<?php
// Library database setup script - run once to create the database, tables, and sample data.

$host = "localhost";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sqlFile = __DIR__ . '/zainstore.sql';
if (!file_exists($sqlFile)) {
    die("Error: zainstore.sql file not found!");
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    die("Error: Failed to read zainstore.sql.");
}

$success = true;
$errorMessage = '';

if ($conn->multi_query($sql)) {
    do {
        if ($conn->errno) {
            $success = false;
            $errorMessage = $conn->error;
            break;
        }
    } while ($conn->more_results() && $conn->next_result());
} else {
    $success = false;
    $errorMessage = $conn->error;
}

if ($success) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Setup Completed</title><script src='https://cdn.tailwindcss.com'></script></head><body class='bg-slate-50 min-h-screen flex items-center justify-center p-6'><div class='max-w-xl w-full bg-white p-8 rounded-3xl shadow'><h1 class='text-3xl font-bold text-emerald-700 mb-4'>✓ Setup Completed</h1><p class='text-slate-700 mb-4'>The library database has been created and seeded successfully.</p><a href='index.php' class='inline-flex items-center rounded-full bg-indigo-600 px-5 py-3 text-white hover:bg-indigo-700 transition'>Go to Home</a></div></body></html>";
} else {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Setup Failed</title><script src='https://cdn.tailwindcss.com'></script></head><body class='bg-slate-50 min-h-screen flex items-center justify-center p-6'><div class='max-w-xl w-full bg-white p-8 rounded-3xl shadow'><h1 class='text-3xl font-bold text-rose-700 mb-4'>✗ Setup Failed</h1><p class='text-slate-700 mb-4'>" . htmlspecialchars($errorMessage) . "</p><p class='text-sm text-slate-500'>Please fix the issue and reload this page.</p></div></body></html>";
}

$conn->close();
?>
