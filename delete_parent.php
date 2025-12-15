<?php
include("db.php");

$parent_id = $_GET['id'] ?? null;

if (!$parent_id) {
    die("Parent ID not provided.");
}

// Delete pupil_parent relationships first (cascade should handle this, but being explicit)
$delete_links = $conn->prepare("DELETE FROM pupil_parent WHERE parent_id = ?");
$delete_links->bind_param("i", $parent_id);
$delete_links->execute();

$sql = "DELETE FROM parent WHERE parent_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $parent_id);

if ($stmt->execute()) {
    header("Location: view_parents.php?deleted=1");
    exit;
} else {
    echo "Error: " . $stmt->error . "<br><a href='view_parents.php'>Back</a>";
}
?>

