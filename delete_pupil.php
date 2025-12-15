<?php
include("db.php");

$pupil_id = $_GET['id'] ?? null;

if (!$pupil_id) {
    die("Pupil ID not provided.");
}

// Delete pupil_parent relationships first (cascade should handle this, but being explicit)
$delete_links = $conn->prepare("DELETE FROM pupil_parent WHERE pupil_id = ?");
$delete_links->bind_param("i", $pupil_id);
$delete_links->execute();

$sql = "DELETE FROM pupil WHERE pupil_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pupil_id);

if ($stmt->execute()) {
    header("Location: view_pupils.php?deleted=1");
    exit;
} else {
    echo "Error: " . $stmt->error . "<br><a href='view_pupils.php'>Back</a>";
}
?>

