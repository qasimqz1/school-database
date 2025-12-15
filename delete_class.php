<?php
include("db.php");

$class_id = $_GET['id'] ?? null;

if (!$class_id) {
    die("Class ID not provided.");
}

// Check if class has pupils
$check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM pupil WHERE class_id = ?");
$check_stmt->bind_param("i", $class_id);
$check_stmt->execute();
$result = $check_stmt->get_result();
$count = $result->fetch_assoc()['count'];

if ($count > 0) {
    // Set class_id to NULL in pupils instead of deleting
    $update_stmt = $conn->prepare("UPDATE pupil SET class_id = NULL WHERE class_id = ?");
    $update_stmt->bind_param("i", $class_id);
    $update_stmt->execute();
}

$sql = "DELETE FROM class WHERE class_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $class_id);

if ($stmt->execute()) {
    header("Location: view_classes.php?deleted=1");
    exit;
} else {
    echo "Error: " . $stmt->error . "<br><a href='view_classes.php'>Back</a>";
}
?>

