<?php
// ==================== FILE: view.php ====================
// View single student record in detail
require_once "conn.php";

// Check if ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=Invalid request");
    exit();
}

$id = $_GET['id'];

// Fetch the record
$stmt = $conn->prepare("SELECT * FROM results WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0) {
    header("Location: index.php?error=Record not found");
    exit();
}

$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .detail-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .detail-item {
            background: rgba(255,255,255,0.95);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            transition: transform 0.3s;
        }
        .detail-item:hover {
            transform: translateX(5px);
        }
        .detail-label {
            font-weight: bold;
            color: #667eea;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .detail-value {
            font-size: 24px;
            color: #333;
            margin-top: 5px;
        }
        .marks-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 25px;
            font-weight: bold;
        }
        .marks-excellent { background: #28a745; color: white; }
        .marks-good { background: #17a2b8; color: white; }
        .marks-average { background: #ffc107; color: #333; }
        .marks-poor { background: #dc3545; color: white; }
        .grade-badge {
            background: #6c5ce7;
            color: white;
            padding: 5px 15px;
            border-radius: 25px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <section>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="detail-card p-4">
                        <div class="text-center mb-4">
                            <h2 class="text-white">📋 Student Details</h2>
                            <p class="text-white-50">Complete information about the student</p>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-label">📌 Student ID</div>
                            <div class="detail-value">#<?php echo $row['id']; ?></div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-label">👨‍🎓 Student Name</div>
                            <div class="detail-value"><?php echo htmlspecialchars($row['name']); ?></div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-label">📚 Grade / Class</div>
                            <div class="detail-value">
                                <span class="grade-badge"><?php echo htmlspecialchars($row['class']); ?></span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-label">⭐ Marks Obtained</div>
                            <div class="detail-value">
                                <?php 
                                $marks = $row['marks'];
                                $badgeClass = '';
                                $status = '';
                                if($marks >= 80) {
                                    $badgeClass = 'marks-excellent';
                                    $status = 'Excellent! 🎉';
                                } elseif($marks >= 60) {
                                    $badgeClass = 'marks-good';
                                    $status = 'Good Job! 👍';
                                } elseif($marks >= 40) {
                                    $badgeClass = 'marks-average';
                                    $status = 'Average 📖';
                                } else {
                                    $badgeClass = 'marks-poor';
                                    $status = 'Needs Improvement 📚';
                                }
                                ?>
                                <span class="marks-badge <?php echo $badgeClass; ?>">
                                    <?php echo $marks; ?> / 100
                                </span>
                                <span class="ms-3 text-muted"><?php echo $status; ?></span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-label">📅 Record Created</div>
                            <div class="detail-value">
                                <?php 
                                if(isset($row['created_at'])) {
                                    echo date('F j, Y, g:i a', strtotime($row['created_at']));
                                } else {
                                    echo 'Not available';
                                }
                                ?>
                            </div>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <a href="index.php" class="btn btn-light btn-lg me-2">← Back to List</a>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-lg me-2">✏️ Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-lg" onclick="return confirm('Are you sure you want to delete this record?')">🗑️ Delete</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>