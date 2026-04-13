<?php
// ==================== FILE: edit.php ====================
// Edit form page - displays current data and allows updates
require_once "conn.php";

// Check if ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=Invalid request");
    exit();
}

$id = $_GET['id'];

// Fetch existing record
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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <section>
        <h1 style="text-align: center;margin: 50px 0;">Edit Student Record</h1>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Update Student Information</h4>
                        </div>
                        <div class="card-body">
                            <form action="update.php" method="post">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                
                                <div class="form-group mb-3">
                                    <label for="name">Student Name</label>
                                    <input type="text" name="name" id="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($row['name']); ?>" required>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="grade">Grade</label>
                                    <select name="grade" id="grade" class="form-control" required>
                                        <option value="">Select a Grade</option>
                                        <option value="Grade 6" <?php echo ($row['class'] == 'Grade 6') ? 'selected' : ''; ?>>Grade 6</option>
                                        <option value="Grade 7" <?php echo ($row['class'] == 'Grade 7') ? 'selected' : ''; ?>>Grade 7</option>
                                        <option value="Grade 8" <?php echo ($row['class'] == 'Grade 8') ? 'selected' : ''; ?>>Grade 8</option>
                                        <option value="Grade 9" <?php echo ($row['class'] == 'Grade 9') ? 'selected' : ''; ?>>Grade 9</option>
                                        <option value="Grade 10" <?php echo ($row['class'] == 'Grade 10') ? 'selected' : ''; ?>>Grade 10</option>
                                    </select>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="marks">Marks (0-100)</label>
                                    <input type="number" name="marks" id="marks" class="form-control" 
                                           value="<?php echo $row['marks']; ?>" min="0" max="100" required>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <button type="submit" name="update" class="btn btn-primary">Update Record</button>
                                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
<?php $conn->close(); ?>