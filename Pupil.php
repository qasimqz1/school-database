<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
<title>Add Pupil</title>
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
    <h2>Add Pupil</h2>
    
    <form id="pupilForm" action="Insert_pupil.php" method="POST">
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" id="name" required>
            <span class="error-message" id="nameError"></span>
        </div>
        
        <div class="form-group">
            <label>Address:</label>
            <input type="text" name="address" id="address" required>
            <span class="error-message" id="addressError"></span>
        </div>
        
        <div class="form-group">
            <label>Medical Info:</label>
            <input type="text" name="medical_info" id="medical_info" required>
            <span class="error-message" id="medical_infoError"></span>
        </div>
        
        <div class="form-group">
            <label>Class:</label>
            <select name="class_id" id="class_id" required>
                <option value="">Select Class</option>
                <?php
                $result = $conn->query("SELECT class_id, class_name FROM class");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['class_id']}'>{$row['class_name']}</option>";
                }
                ?>
            </select>
            <span class="error-message" id="class_idError"></span>
        </div>
        
        <button type="submit">Save Pupil</button>
    </form>
</div>

<script>
document.getElementById('pupilForm').addEventListener('submit', function(e) {
    let isValid = true;
    
    // Clear previous errors
    document.querySelectorAll('.error-message').forEach(msg => {
        msg.classList.remove('show');
        msg.textContent = '';
    });
    document.querySelectorAll('input, select').forEach(field => {
        field.classList.remove('error');
    });
    
    // Validate Name
    const name = document.getElementById('name').value.trim();
    if (!name) {
        showError('name', 'Name is required');
        isValid = false;
    } else if (name.length < 2) {
        showError('name', 'Name must be at least 2 characters');
        isValid = false;
    }
    
    // Validate Address
    const address = document.getElementById('address').value.trim();
    if (!address) {
        showError('address', 'Address is required');
        isValid = false;
    } else if (address.length < 5) {
        showError('address', 'Address must be at least 5 characters');
        isValid = false;
    }
    
    // Validate Medical Info
    const medicalInfo = document.getElementById('medical_info').value.trim();
    if (!medicalInfo) {
        showError('medical_info', 'Medical info is required');
        isValid = false;
    }
    
    // Validate Class
    const classId = document.getElementById('class_id').value;
    if (!classId) {
        showError('class_id', 'Please select a class');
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