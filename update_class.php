<?php
include("db.php");

if (
    empty($_POST['class_id']) ||
    empty($_POST['class_name']) ||
    empty($_POST['capacity'])
) {
    die("All fields are required.");
}

$class_id = $_POST['class_id'];
$class_name = $_POST['class_name'];
$capacity = $_POST['capacity'];
$teacher_id = $_POST['teacher_id'] ?: null;

// Check if teacher already has a different class (one-to-one relationship)
if ($teacher_id) {
    $check_stmt = $conn->prepare("SELECT class_id FROM class WHERE teacher_id = ? AND class_id != ?");
    $check_stmt->bind_param("ii", $teacher_id, $class_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "Error: This teacher is already assigned to another class. A teacher can only teach one class.<br><a href='edit_class.php?id=$class_id'>Go back</a>";
        exit;
    }
}

$sql = "UPDATE class SET class_name = ?, capacity = ?, teacher_id = ? WHERE class_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("siii", $class_name, $capacity, $teacher_id, $class_id);

if ($stmt->execute()) {
    header("Location: view_classes.php?updated=1");
    exit;
} else {
    if (strpos($stmt->error, 'unique_teacher') !== false) {
        echo "Error: This teacher is already assigned to another class. A teacher can only teach one class.<br><a href='edit_class.php?id=$class_id'>Go back</a>";
    } else {
        echo "Error: " . $stmt->error . "<br><a href='view_classes.php'>Back</a>";
    }
}
?>

