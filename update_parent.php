<?php
include("db.php");

if (
    empty($_POST['parent_id']) ||
    empty($_POST['name']) ||
    empty($_POST['address']) ||
    empty($_POST['phone'])
) {
    die("All fields are required.");
}

$parent_id = $_POST['parent_id'];
$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];

$sql = "UPDATE parent SET name = ?, address = ?, phone = ? WHERE parent_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $name, $address, $phone, $parent_id);

if ($stmt->execute()) {
    header("Location: view_parents.php?updated=1");
    exit;
} else {
    echo "Error: " . $stmt->error . "<br><a href='view_parents.php'>Back</a>";
}
?>

