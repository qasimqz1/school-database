<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
<title>View Parents</title>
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
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 30px;
    }
    
    h1 {
        color: #1f2937;
        margin-bottom: 20px;
    }
    
    .actions {
        margin-bottom: 20px;
    }
    
    .btn {
        display: inline-block;
        padding: 10px 20px;
        background: #1f2937;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        margin-right: 10px;
        transition: background 0.2s;
    }
    
    .btn:hover {
        background: #374151;
    }
    
    .btn-danger {
        background: #dc2626;
    }
    
    .btn-danger:hover {
        background: #b91c1c;
    }
    
    .btn-edit {
        background: #2563eb;
    }
    
    .btn-edit:hover {
        background: #1d4ed8;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }
    
    th {
        background: #f9fafb;
        font-weight: 600;
        color: #1f2937;
    }
    
    tr:hover {
        background: #f9fafb;
    }
    
    .actions-cell {
        white-space: nowrap;
    }
</style>
</head>
<body>

<div class="container">
    <h1>Parents</h1>
    
    <div class="actions">
        <a href="index.php" class="btn">Back to Home</a>
        <a href="parents.php" class="btn">Add New Parent</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM parent ORDER BY parent_id DESC");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['parent_id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                    echo "<td class='actions-cell'>";
                    echo "<a href='edit_parent.php?id=" . $row['parent_id'] . "' class='btn btn-edit' style='padding: 6px 12px; font-size: 0.9em;'>Edit</a> ";
                    echo "<a href='delete_parent.php?id=" . $row['parent_id'] . "' class='btn btn-danger' style='padding: 6px 12px; font-size: 0.9em;' onclick='return confirm(\"Are you sure you want to delete this parent?\");'>Delete</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align: center; color: #6b7280;'>No parents found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>

