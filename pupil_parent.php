<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
<title>Link Parent to Pupil</title>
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
    
    select {
        width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 1em;
        margin-bottom: 5px;
    }
    
    select.error {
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
    <h2>Link Parent to Pupil</h2>
    
    <form id="linkForm" action="insert_pupil_parent.php" method="POST">
        <div class="form-group">
            <label>Pupil:</label>
            <select name="pupil_id" id="pupil_id" required>
                <option value="">Select Pupil</option>
                <?php
                $result = $conn->query("SELECT pupil_id, name FROM pupil");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['pupil_id']}'>{$row['name']}</option>";
                }
                ?>
            </select>
            <span class="error-message" id="pupil_idError"></span>
        </div>
        
        <div class="form-group">
            <label>Parent:</label>
            <select name="parent_id" id="parent_id" required>
                <option value="">Select Parent</option>
                <?php
                $result = $conn->query("SELECT parent_id, name FROM parent");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['parent_id']}'>{$row['name']}</option>";
                }
                ?>
            </select>
            <span class="error-message" id="parent_idError"></span>
        </div>
        
        <button type="submit">Link</button>
    </form>
</div>

<script>
document.getElementById('linkForm').addEventListener('submit', function(e) {
    let isValid = true;
    
    // Clear previous errors
    document.querySelectorAll('.error-message').forEach(msg => {
        msg.classList.remove('show');
        msg.textContent = '';
    });
    document.querySelectorAll('select').forEach(field => {
        field.classList.remove('error');
    });
    
    // Validate Pupil
    const pupilId = document.getElementById('pupil_id').value;
    if (!pupilId) {
        showError('pupil_id', 'Please select a pupil');
        isValid = false;
    }
    
    // Validate Parent
    const parentId = document.getElementById('parent_id').value;
    if (!parentId) {
        showError('parent_id', 'Please select a parent');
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
