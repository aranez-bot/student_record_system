<?php
// ==================== FILE: update.php ====================
// Process the update operation
require_once "conn.php";

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $grade = trim($_POST['grade']);
    $marks = trim($_POST['marks']);
    
    // Validate inputs
    if(empty($name) || empty($grade) || empty($marks)) {
        header("Location: edit.php?id=$id&error=All fields are required");
        exit();
    }
    
    if(!is_numeric($marks) || $marks < 0 || $marks > 100) {
        header("Location: edit.php?id=$id&error=Marks must be between 0 and 100");
        exit();
    }
    
    // Prepare and execute update statement
    $stmt = $conn->prepare("UPDATE results SET name = ?, class = ?, marks = ? WHERE id = ?");
    $stmt->bind_param("ssii", $name, $grade, $marks, $id);
    
    if($stmt->execute()) {
        header("Location: index.php?msg=Student record updated successfully");
    } else {
        header("Location: edit.php?id=$id&error=Failed to update: " . $conn->error);
    }
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
}
exit();
?>