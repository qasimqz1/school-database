<?php
include("db.php");

if (
    empty($_POST['pupil_id']) ||
    empty($_POST['name']) ||
    empty($_POST['address']) ||
    empty($_POST['medical_info'])
) {
    die("All fields are required.");
}

$pupil_id = $_POST['pupil_id'];
$name = $_POST['name'];
$address = $_POST['address'];
$medical_info = $_POST['medical_info'];
$class_id = $_POST['class_id'] ?: null;

$sql = "UPDATE pupil SET name = ?, address = ?, medical_info = ?, class_id = ? WHERE pupil_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssii", $name, $address, $medical_info, $class_id, $pupil_id);

if ($stmt->execute()) {
    header("Location: view_pupils.php?updated=1");
    exit;
} else {
    echo "Error: " . $stmt->error . "<br><a href='view_pupils.php'>Back</a>";
}
?>

