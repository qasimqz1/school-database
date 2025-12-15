<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
<title>School Management System</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f5f7fa;
        min-height: 100vh;
        padding: 20px;
    }
    
    .container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 40px;
    }
    
    header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid #e5e7eb;
    }
    
    h1 {
        color: #1f2937;
        font-size: 2.5em;
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .subtitle {
        color: #6b7280;
        font-size: 1.1em;
        font-weight: 400;
    }
    
    .nav-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    
    .nav-item {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 25px;
        text-align: center;
        transition: all 0.2s ease;
        text-decoration: none;
        color: #1f2937;
        display: block;
    }
    
    .nav-item:hover {
        background: #1f2937;
        border-color: #1f2937;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(31, 41, 55, 0.15);
    }
    
    .nav-item h2 {
        font-size: 1.3em;
        margin-bottom: 10px;
        color: inherit;
    }
    
    .nav-item p {
        font-size: 0.9em;
        color: #6b7280;
        margin: 0;
        font-weight: 400;
    }
    
    .nav-item:hover p {
        color: rgba(255,255,255,0.85);
    }
    
    .stats-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
        padding: 20px;
        background: #f9fafb;
        border-radius: 6px;
    }
    
    .stat-item {
        text-align: center;
        cursor: pointer;
        padding: 10px;
        border-radius: 6px;
        transition: background 0.2s;
    }
    
    .stat-item:hover {
        background: #e5e7eb;
    }
    
    .stat-item a {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    
    .stat-number {
        font-size: 2em;
        font-weight: 600;
        color: #1f2937;
        display: block;
    }
    
    .stat-label {
        font-size: 0.85em;
        color: #6b7280;
        margin-top: 5px;
    }
    
    .view-section {
        margin-top: 30px;
        padding-top: 30px;
        border-top: 2px solid #e5e7eb;
    }
    
    .view-section h3 {
        color: #1f2937;
        margin-bottom: 15px;
        font-size: 1.2em;
    }
</style>
</head>
<body>

<?php
// Get statistics from database
$teacher_count = $conn->query("SELECT COUNT(*) as count FROM teacher")->fetch_assoc()['count'];
$class_count = $conn->query("SELECT COUNT(*) as count FROM class")->fetch_assoc()['count'];
$pupil_count = $conn->query("SELECT COUNT(*) as count FROM pupil")->fetch_assoc()['count'];
$parent_count = $conn->query("SELECT COUNT(*) as count FROM parent")->fetch_assoc()['count'];
?>

<div class="container">
    <header>
        <h1>School Management System</h1>
        <p class="subtitle">Administrative Portal</p>
    </header>
    
    <div class="stats-section">
        <a href="view_teachers.php">
            <div class="stat-item">
                <span class="stat-number"><?php echo $teacher_count; ?></span>
                <span class="stat-label">Teachers</span>
            </div>
        </a>
        <a href="view_classes.php">
            <div class="stat-item">
                <span class="stat-number"><?php echo $class_count; ?></span>
                <span class="stat-label">Classes</span>
            </div>
        </a>
        <a href="view_pupils.php">
            <div class="stat-item">
                <span class="stat-number"><?php echo $pupil_count; ?></span>
                <span class="stat-label">Pupils</span>
            </div>
        </a>
        <a href="view_parents.php">
            <div class="stat-item">
                <span class="stat-number"><?php echo $parent_count; ?></span>
                <span class="stat-label">Parents</span>
            </div>
        </a>
    </div>
    
    <div class="view-section">
        <h3>View All Records</h3>
        <div class="nav-grid">
            <a href="view_teachers.php" class="nav-item">
                <h2>View Teachers</h2>
                <p>All Teachers</p>
            </a>
            <a href="view_classes.php" class="nav-item">
                <h2>View Classes</h2>
                <p>All Classes</p>
            </a>
            <a href="view_pupils.php" class="nav-item">
                <h2>View Pupils</h2>
                <p>All Pupils</p>
            </a>
            <a href="view_parents.php" class="nav-item">
                <h2>View Parents</h2>
                <p>All Parents</p>
            </a>
        </div>
    </div>
    
    <div class="nav-grid">
        <a href="teachers.php" class="nav-item">
            <h2>Teachers</h2>
            <p>Add Teacher</p>
        </a>
        
        <a href="classes.php" class="nav-item">
            <h2>Classes</h2>
            <p>Add Class</p>
        </a>
        
        <a href="Pupil.php" class="nav-item">
            <h2>Pupils</h2>
            <p>Add Pupil</p>
        </a>
        
        <a href="parents.php" class="nav-item">
            <h2>Parents</h2>
            <p>Add Parent</p>
        </a>
        
        <a href="pupil_parent.php" class="nav-item">
            <h2>Link</h2>
            <p>Link Parent to Pupil</p>
        </a>
    </div>
</div>

</body>
</html>