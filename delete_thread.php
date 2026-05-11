<?php
session_start();
include "Part/db_connect.php";

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['threadid']) || !is_numeric($_GET['threadid'])) {
    header("Location: Index.php?error=InvalidThread");
    exit();
}

$thread_id = intval($_GET['threadid']);
$user_id = $_SESSION['sno'];

// Check if the thread belongs to the logged-in user
$sql = "SELECT * FROM threads WHERE thread_id = ? AND thread_user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $thread_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    // Unauthorized or thread not found
    $stmt->close();
    header("Location: Index.php?error=UnauthorizedOrNotFound");
    exit();
}
$stmt->close();

// Delete the thread (replies will be deleted by ON DELETE CASCADE)
$del_sql = "DELETE FROM threads WHERE thread_id = ? AND thread_user_id = ?";
$del_stmt = $conn->prepare($del_sql);
$del_stmt->bind_param("ii", $thread_id, $user_id);
$del_stmt->execute();
$del_stmt->close();

header("Location: Threadlist.php?delete=success");
exit();
