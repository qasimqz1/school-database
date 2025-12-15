<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
<title>Add Class</title>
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
    
    button {
        background: #1f2937;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 1em;
        cursor: pointer;
        margin-top: 10px;
    }
    
    button:hover {
        background: #374151;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Add Class</h2>
    
    <form id="classForm" action="insert_class.php" method="POST">
        <div class="form-group">
            <label>Class Name:</label>
            <input type="text" name="class_name" id="class_name" required>
            <span class="error-message" id="class_nameError"></span>
        </div>
        
        <div class="form-group">
            <label>Capacity:</label>
            <input type="number" name="capacity" id="capacity" min="1" required>
            <span class="error-message" id="capacityError"></span>
        </div>
        
        <div class="form-group">
            <label>Teacher:</label>
            <select name="teacher_id" id="teacher_id" required>
                <option value="">Select Teacher</option>
                <?php
                // Only show teachers who don't have a class yet (one-to-one relationship)
                $result = $conn->query("SELECT t.teacher_id, t.name FROM teacher t 
                                        LEFT JOIN class c ON t.teacher_id = c.teacher_id 
                                        WHERE c.teacher_id IS NULL");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['teacher_id']}'>{$row['name']}</option>";
                }
                ?>
            </select>
            <span class="error-message" id="teacher_idError"></span>
            <?php
            $available_teachers = $conn->query("SELECT COUNT(*) as count FROM teacher t 
                                                LEFT JOIN class c ON t.teacher_id = c.teacher_id 
                                                WHERE c.teacher_id IS NULL")->fetch_assoc()['count'];
            if ($available_teachers == 0) {
                echo "<p style='color: #dc2626; font-size: 0.85em; margin-top: 5px;'>No available teachers. All teachers are already assigned to a class.</p>";
            }
            ?>
        </div>
        
        <button type="submit">Save Class</button>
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