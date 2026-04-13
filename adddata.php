<?php
// ==================== FILE: adddata.php ====================
// Process adding new student record
require_once "conn.php";

if(isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $grade = trim($_POST['grade']);
    $marks = trim($_POST['marks']);
    
    // Validate inputs
    if(empty($name) || empty($grade) || empty($marks)) {
        header("Location: index.php?error=All fields are required");
        exit();
    }
    
    if(!is_numeric($marks) || $marks < 0 || $marks > 100) {
        header("Location: index.php?error=Marks must be between 0 and 100");
        exit();
    }
    
    // Prepare and execute insert statement
    $stmt = $conn->prepare("INSERT INTO results (name, class, marks) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $grade, $marks);
    
    if($stmt->execute()) {
        header("Location: index.php?msg=Student added successfully");
    } else {
        header("Location: index.php?error=Failed to add student: " . $conn->error);
    }
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
}
exit();
?>