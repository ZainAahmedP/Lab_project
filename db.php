<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "zainstore";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    $errorMessage = "Database connection failed: " . $conn->connect_error;
    if ($conn->connect_errno === 1049) {
        $errorMessage = "Database '<strong>$dbname</strong>' not found. Run <a href='setup.php' class='text-indigo-600 underline'>setup.php</a> to create it.";
    }
    die("<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Setup Required</title><script src='https://cdn.tailwindcss.com'></script></head><body class='bg-slate-50 min-h-screen flex items-center justify-center p-6'><div class='max-w-xl w-full bg-white p-8 rounded-3xl shadow'><h1 class='text-2xl font-bold mb-4'>Setup required</h1><p class='text-slate-700 mb-4'>$errorMessage</p><p class='text-sm text-slate-500'>If this is the first time running the project, open <code class='bg-slate-100 px-2 py-1 rounded'>setup.php</code> in your browser.</p></div></body></html>");
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function isLibrarySetup($conn) {
    $requiredTables = ['users', 'students', 'books', 'issued_books'];
    $stmt = $conn->prepare(
        "SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name IN (?,?,?,?)"
    );
    $stmt->bind_param('ssss', $requiredTables[0], $requiredTables[1], $requiredTables[2], $requiredTables[3]);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->num_rows;
    $stmt->close();
    return $count === count($requiredTables);
}

if (basename($_SERVER['PHP_SELF']) !== 'setup.php' && !isLibrarySetup($conn)) {
    header('Location: setup.php');
    exit();
}
?>
