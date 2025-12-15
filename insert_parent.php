<?php
include("db.php");

// Server-side validation
if (
    empty($_POST['name']) ||
    empty($_POST['address']) ||
    empty($_POST['phone'])
) {
    die("All fields are required.");
}

$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];

$sql = "INSERT INTO parent (name, address, phone)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $address, $phone);

if ($stmt->execute()) {
    echo "Parent added successfully.<br><a href='index.php'>Back to menu</a>";
} else {
    echo "Error: " . $stmt->error;
}
?>

