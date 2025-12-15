<?php include("db.php"); 

$teacher_id = $_GET['id'] ?? null;
$teacher = null;

if ($teacher_id) {
    $stmt = $conn->prepare("SELECT * FROM teacher WHERE teacher_id = ?");
    $stmt->bind_param("i", $teacher_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $teacher = $result->fetch_assoc();
}

if (!$teacher) {
    die("Teacher not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Teacher</title>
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
    }
    
    .btn-cancel:hover {
        background: #4b5563;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Edit Teacher</h2>
    
    <form id="teacherForm" action="update_teacher.php" method="POST">
        <input type="hidden" name="teacher_id" value="<?php echo $teacher['teacher_id']; ?>">
        
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($teacher['name']); ?>" required>
            <span class="error-message" id="nameError"></span>
        </div>
        
        <div class="form-group">
            <label>Address:</label>
            <input type="text" name="address" id="address" value="<?php echo htmlspecialchars($teacher['address']); ?>" required>
            <span class="error-message" id="addressError"></span>
        </div>
        
        <div class="form-group">
            <label>Phone:</label>
            <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($teacher['phone']); ?>" required>
            <span class="error-message" id="phoneError"></span>
        </div>
        
        <div class="form-group">
            <label>Salary:</label>
            <input type="number" name="salary" id="salary" step="0.01" value="<?php echo $teacher['salary']; ?>" required>
            <span class="error-message" id="salaryError"></span>
        </div>
        
        <div class="form-group">
            <label>Background Check:</label>
            <select name="background_check" id="background_check" required>
                <option value="">Select</option>
                <option value="1" <?php echo $teacher['background_check'] ? 'selected' : ''; ?>>Yes</option>
                <option value="0" <?php echo !$teacher['background_check'] ? 'selected' : ''; ?>>No</option>
            </select>
            <span class="error-message" id="background_checkError"></span>
        </div>
        
        <button type="submit">Update Teacher</button>
        <a href="view_teachers.php" class="btn-cancel" style="text-decoration: none; display: inline-block; padding: 12px 24px;">Cancel</a>
    </form>
</div>

<script>
document.getElementById('teacherForm').addEventListener('submit', function(e) {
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
    } else if (!/^[A-Za-z\s]+$/.test(name)) {
        showError('name', 'Name can only contain letters and spaces');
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
    
    // Validate Phone
    const phone = document.getElementById('phone').value.trim();
    if (!phone) {
        showError('phone', 'Phone is required');
        isValid = false;
    } else if (!/^[0-9]{10,15}$/.test(phone)) {
        showError('phone', 'Phone must be 10-15 digits');
        isValid = false;
    }
    
    // Validate Salary
    const salary = document.getElementById('salary').value;
    if (!salary) {
        showError('salary', 'Salary is required');
        isValid = false;
    } else if (parseFloat(salary) <= 0) {
        showError('salary', 'Salary must be greater than 0');
        isValid = false;
    }
    
    // Validate Background Check
    const backgroundCheck = document.getElementById('background_check').value;
    if (!backgroundCheck) {
        showError('background_check', 'Please select background check status');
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

