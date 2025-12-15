<?php include("db.php"); 

$parent_id = $_GET['id'] ?? null;
$parent = null;

if ($parent_id) {
    $stmt = $conn->prepare("SELECT * FROM parent WHERE parent_id = ?");
    $stmt->bind_param("i", $parent_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $parent = $result->fetch_assoc();
}

if (!$parent) {
    die("Parent not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Parent</title>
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
    
    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 1em;
        margin-bottom: 5px;
    }
    
    input.error {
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
    <h2>Edit Parent</h2>
    
    <form id="parentForm" action="update_parent.php" method="POST">
        <input type="hidden" name="parent_id" value="<?php echo $parent['parent_id']; ?>">
        
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($parent['name']); ?>" required>
            <span class="error-message" id="nameError"></span>
        </div>
        
        <div class="form-group">
            <label>Address:</label>
            <input type="text" name="address" id="address" value="<?php echo htmlspecialchars($parent['address']); ?>" required>
            <span class="error-message" id="addressError"></span>
        </div>
        
        <div class="form-group">
            <label>Phone:</label>
            <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($parent['phone']); ?>" required>
            <span class="error-message" id="phoneError"></span>
        </div>
        
        <button type="submit">Update Parent</button>
        <a href="view_parents.php" class="btn-cancel">Cancel</a>
    </form>
</div>

<script>
document.getElementById('parentForm').addEventListener('submit', function(e) {
    let isValid = true;
    
    // Clear previous errors
    document.querySelectorAll('.error-message').forEach(msg => {
        msg.classList.remove('show');
        msg.textContent = '';
    });
    document.querySelectorAll('input').forEach(field => {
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

