<?php
include("db.php");

// Server-side validation
if (
    empty($_POST['name']) ||
    empty($_POST['address']) ||
    empty($_POST['phone']) ||
    empty($_POST['salary'])
) {
    die("All fields are required.");
}

$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$salary = $_POST['salary'];
$background_check = $_POST['background_check'];

$sql = "INSERT INTO teacher (name, address, phone, salary, background_check)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssdi", $name, $address, $phone, $salary, $background_check);

if ($stmt->execute()) {
    echo "Teacher added successfully.<br><a href='index.php'>Back to menu</a>";
} else {
    echo "Error: " . $stmt->error;
}
?>