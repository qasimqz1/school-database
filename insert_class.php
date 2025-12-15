<?php
include("db.php");

$class_name = $_POST['class_name'];
$capacity = $_POST['capacity'];
$teacher_id = $_POST['teacher_id'];

// Check if teacher already has a class (one-to-one relationship)
$check_stmt = $conn->prepare("SELECT class_id FROM class WHERE teacher_id = ?");
$check_stmt->bind_param("i", $teacher_id);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    echo "Error: This teacher is already assigned to a class. A teacher can only teach one class.<br><a href='classes.php'>Go back</a>";
    exit;
}

$sql = "INSERT INTO class (class_name, capacity, teacher_id)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $class_name, $capacity, $teacher_id);

if ($stmt->execute()) {
    echo "Class added successfully.<br><a href='index.php'>Back to menu</a>";
} else {
    if (strpos($stmt->error, 'unique_teacher') !== false) {
        echo "Error: This teacher is already assigned to a class. A teacher can only teach one class.<br><a href='classes.php'>Go back</a>";
    } else {
        echo "Error: " . $stmt->error . "<br><a href='classes.php'>Go back</a>";
    }
}
?>