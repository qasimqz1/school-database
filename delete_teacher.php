<?php
include("db.php");

$teacher_id = $_GET['id'] ?? null;

if (!$teacher_id) {
    die("Teacher ID not provided.");
}

// Check if teacher is assigned to any classes
$check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM class WHERE teacher_id = ?");
$check_stmt->bind_param("i", $teacher_id);
$check_stmt->execute();
$result = $check_stmt->get_result();
$count = $result->fetch_assoc()['count'];

if ($count > 0) {
    // Set teacher_id to NULL in classes instead of deleting
    $update_stmt = $conn->prepare("UPDATE class SET teacher_id = NULL WHERE teacher_id = ?");
    $update_stmt->bind_param("i", $teacher_id);
    $update_stmt->execute();
}

$sql = "DELETE FROM teacher WHERE teacher_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);

if ($stmt->execute()) {
    header("Location: view_teachers.php?deleted=1");
    exit;
} else {
    echo "Error: " . $stmt->error . "<br><a href='view_teachers.php'>Back</a>";
}
?>

