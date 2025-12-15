<?php
include("db.php");

$pupil_id = $_POST['pupil_id'];
$parent_id = $_POST['parent_id'];

$sql = "INSERT INTO pupil_parent (pupil_id, parent_id)
        VALUES (?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $pupil_id, $parent_id);

if ($stmt->execute()) {
    echo "Parent linked successfully.<br><a href='index.php'>Back to menu</a>";
} else {
    echo "Error: " . $stmt->error;
}
?>

