<?php
// ==================== FILE: index.php (UPDATED with View button) ====================
// Main page - displays all records and add form
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP - MYSQL - CRUD</title>
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2"
        crossorigin="anonymous"></script>
</head>

<body>
    <section>
        <h1 style="text-align: center;margin: 50px 0;">PHP CRUD operations with MySQL</h1>
        <div class="container">
            <!-- Display success/error messages -->
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="adddata.php" method="post">
               <div class="row">
                    <div class="form-group col-lg-4">
                        <label for=""><i class="fas fa-user-graduate"></i> Student Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter student name" required>
                    </div>
                    <div class="form-group col-lg-3">
                        <label for=""><i class="fas fa-book"></i> Grade</label>
                        <select name="grade" id="grade" class="form-control" required>
                            <option value="">Select a Grade</option>
                            <option value="Grade 6">Grade 6</option>
                            <option value="Grade 7">Grade 7</option>
                            <option value="Grade 8">Grade 8</option>
                            <option value="Grade 9">Grade 9</option>
                            <option value="Grade 10">Grade 10</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-3">
                        <label for=""><i class="fas fa-star"></i> Marks (0-100)</label>
                        <input type="number" name="marks" id="marks" class="form-control" placeholder="Enter marks" min="0" max="100" required>
                    </div>
                    <div class="form-group col-lg-2" style="display: grid;align-items:  flex-end;">
                        <button type="submit" name="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Student
                        </button>
                    </div>
               </div>
            </form>
        </div>
    </section>

    <section style="margin: 50px 0;">
        <div class="container">
            <!-- Search and filter section -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search by name, grade, or marks...">
                </div>
                <div class="col-md-3">
                    <select id="gradeFilter" class="form-control">
                        <option value="">All Grades</option>
                        <option value="Grade 6">Grade 6</option>
                        <option value="Grade 7">Grade 7</option>
                        <option value="Grade 8">Grade 8</option>
                        <option value="Grade 9">Grade 9</option>
                        <option value="Grade 10">Grade 10</option>
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <span id="recordCount" class="badge bg-info p-2">Loading...</span>
                </div>
            </div>

            <table class="table table-dark table-hover">
                <thead>
                    <tr style="background-color: #1a1a2e;">
                        <th scope="col">#</th>
                        <th scope="col"><i class="fas fa-user"></i> Student Name</th>
                        <th scope="col"><i class="fas fa-graduation-cap"></i> Grade</th>
                        <th scope="col"><i class="fas fa-chart-line"></i> Marks</th>
                        <th scope="col"><i class="fas fa-eye"></i> View</th>
                        <th scope="col"><i class="fas fa-edit"></i> Edit</th>
                        <th scope="col"><i class="fas fa-trash"></i> Delete</th>
                    </tr>
                </thead>
                <tbody id="studentTableBody">
                    <?php 
                        require_once "conn.php";
                        $sql_query = "SELECT * FROM results ORDER BY id DESC";
                        if ($result = $conn->query($sql_query)) {
                            if($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) { 
                                    $Id = $row['id'];
                                    $Name = $row['name'];
                                    $Grade = $row['class'];
                                    $Marks = $row['marks'];
                                    
                                    // Determine mark color
                                    $markColor = '';
                                    if($Marks >= 80) $markColor = 'text-success';
                                    elseif($Marks >= 60) $markColor = 'text-info';
                                    elseif($Marks >= 40) $markColor = 'text-warning';
                                    else $markColor = 'text-danger';
                    ?>
                    
                    <tr class="student-row">
                        <td><?php echo $Id; ?></td>
                        <td>><?php echo htmlspecialchars($Name); ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($Grade); ?></span></td>
                        <td><span class="<?php echo $markColor; ?> fw-bold"><?php echo $Marks; ?> / 100</span></td>
                        <td>
                            <a href="view.php?id=<?php echo $Id; ?>" class="btn btn-info btn-sm" title="View Details">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                        <td>
                            <a href="edit.php?id=<?php echo $Id; ?>" class="btn btn-primary btn-sm" title="Edit Record">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                        <td>
                            <a href="delete.php?id=<?php echo $Id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?')" title="Delete Record">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>

                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="7" class="text-center">📭 No records found. Add your first student!</td></tr>';
                            }
                        } else {
                            echo '<tr><td colspan="7" class="text-center">❌ Error loading records</td></tr>';
                        }
                        $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </section>

    <script>
        // Search and filter functionality
        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const gradeFilter = document.getElementById('gradeFilter').value;
            const rows = document.querySelectorAll('.student-row');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                const grade = row.cells[2].textContent;
                const marks = row.cells[3].textContent;
                
                const matchesSearch = name.includes(searchTerm) || grade.toLowerCase().includes(searchTerm) || marks.includes(searchTerm);
                const matchesGrade = gradeFilter === '' || grade.includes(gradeFilter);
                
                if (matchesSearch && matchesGrade) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            document.getElementById('recordCount').textContent = visibleCount + ' record(s) found';
        }
        
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('gradeFilter').addEventListener('change', filterTable);
        
        // Initial count
        setTimeout(() => {
            const totalRows = document.querySelectorAll('.student-row:not([style*="display: none"])').length;
            document.getElementById('recordCount').textContent = totalRows + ' record(s) found';
        }, 100);
    </script>

    <style>
        .table-hover tbody tr:hover {
            background-color: #2d2d3a !important;
            transform: scale(1.01);
            transition: all 0.3s ease;
        }
        .btn-sm {
            margin: 0 2px;
        }
        .badge {
            font-size: 12px;
            padding: 5px 10px;
        }
    </style>
</body>
</html>