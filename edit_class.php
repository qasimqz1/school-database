<?php include("db.php"); 

$class_id = $_GET['id'] ?? null;
$class = null;

if ($class_id) {
    $stmt = $conn->prepare("SELECT * FROM class WHERE class_id = ?");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $class = $result->fetch_assoc();
}

if (!$class) {
    die("Class not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Class</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f5f7fa;
        padding: 20px;
    }
    
    .container {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 30px;
    }
    
    h2 {
        color: #1f2937;
        margin-bottom: 20px;
    }
    
    label {
        display: block;
        margin-bottom: 5px;
        color: #374151;
        font-weight: 500;
    }
    
    input, select {
        width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 1em;
        margin-bottom: 5px;
    }
    
    input.error, select.error {
        border-color: #dc2626;
    }
    
    .error-message {
        color: #dc2626;
        font-size: 0.85em;
        margin-bottom: 15px;
        display: none;
    }
    
    .error-message.show {
        display: block;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    button {
        background: #1f2937;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 1em;
        cursor: pointer;
        margin-right: 10px;
    }
    
    button:hover {
        background: #374151;
    }
    
    .btn-cancel {
        background: #6b7280;
        text-decoration: none;
        display: inline-block;
        padding: 12px 24px;
        border-radius: 6px;
    }
    
    .btn-cancel:hover {
        background: #4b5563;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Edit Class</h2>
    
    <form id="classForm" action="update_class.php" method="POST">
        <input type="hidden" name="class_id" value="<?php echo $class['class_id']; ?>">
        
        <div class="form-group">
            <label>Class Name:</label>
            <input type="text" name="class_name" id="class_name" value="<?php echo htmlspecialchars($class['class_name']); ?>" required>
            <span class="error-message" id="class_nameError"></span>
        </div>
        
        <div class="form-group">
            <label>Capacity:</label>
            <input type="number" name="capacity" id="capacity" min="1" value="<?php echo $class['capacity']; ?>" required>
            <span class="error-message" id="capacityError"></span>
        </div>
        
        <div class="form-group">
            <label>Teacher:</label>
            <select name="teacher_id" id="teacher_id" required>
                <option value="">Select Teacher</option>
                <?php
                // Show current teacher and teachers who don't have a class yet
                $result = $conn->query("SELECT t.teacher_id, t.name, c.class_id as has_class 
                                        FROM teacher t 
                                        LEFT JOIN class c ON t.teacher_id = c.teacher_id 
                                        WHERE c.teacher_id IS NULL OR c.class_id = {$class['class_id']}");
                while ($row = $result->fetch_assoc()) {
                    $selected = ($row['teacher_id'] == $class['teacher_id']) ? 'selected' : '';
                    echo "<option value='{$row['teacher_id']}' $selected>{$row['name']}</option>";
                }
                ?>
            </select>
            <span class="error-message" id="teacher_idError"></span>
        </div>
        
        <button type="submit">Update Class</button>
        <a href="view_classes.php" class="btn-cancel">Cancel</a>
    </form>
</div>

<script>
document.getElementById('classForm').addEventListener('submit', function(e) {
    let isValid = true;
    
    // Clear previous errors
    document.querySelectorAll('.error-message').forEach(msg => {
        msg.classList.remove('show');
        msg.textContent = '';
    });
    document.querySelectorAll('input, select').forEach(field => {
        field.classList.remove('error');
    });
    
    // Validate Class Name
    const className = document.getElementById('class_name').value.trim();
    if (!className) {
        showError('class_name', 'Class name is required');
        isValid = false;
    } else if (className.length < 2) {
        showError('class_name', 'Class name must be at least 2 characters');
        isValid = false;
    }
    
    // Validate Capacity
    const capacity = document.getElementById('capacity').value;
    if (!capacity) {
        showError('capacity', 'Capacity is required');
        isValid = false;
    } else if (parseInt(capacity) < 1) {
        showError('capacity', 'Capacity must be at least 1');
        isValid = false;
    } else if (parseInt(capacity) > 100) {
        showError('capacity', 'Capacity cannot exceed 100');
        isValid = false;
    }
    
    // Validate Teacher
    const teacherId = document.getElementById('teacher_id').value;
    if (!teacherId) {
        showError('teacher_id', 'Please select a teacher');
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
    }
});

function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorMsg = document.getElementById(fieldId + 'Error');
    field.classList.add('error');
    errorMsg.textContent = message;
    errorMsg.classList.add('show');
}
</script>

</body>
</html>

