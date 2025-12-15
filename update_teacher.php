<?php
include("db.php");

if (
    empty($_POST['teacher_id']) ||
    empty($_POST['name']) ||
    empty($_POST['address']) ||
    empty($_POST['phone']) ||
    empty($_POST['salary'])
) {
    die("All fields are required.");
}

$teacher_id = $_POST['teacher_id'];
$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$salary = $_POST['salary'];
$background_check = $_POST['background_check'];

$sql = "UPDATE teacher SET name = ?, address = ?, phone = ?, salary = ?, background_check = ? WHERE teacher_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssdii", $name, $address, $phone, $salary, $background_check, $teacher_id);

if ($stmt->execute()) {
    header("Location: view_teachers.php?updated=1");
    exit;
} else {
    echo "Error: " . $stmt->error . "<br><a href='view_teachers.php'>Back</a>";
}
?>

