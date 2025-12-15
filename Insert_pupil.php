<?php
include("db.php");

$name = $_POST['name'];
$address = $_POST['address'];
$medical_info = $_POST['medical_info'];
$class_id = $_POST['class_id'];

$sql = "INSERT INTO pupil (name, address, medical_info, class_id)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $name, $address, $medical_info, $class_id);

if ($stmt->execute()) {
    echo "Pupil added successfully.<br><a href='index.php'>Back to menu</a>";
} else {
    echo "Error: " . $stmt->error;
}
?>