<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
<?php
// Include the database connection file. This file must exist and contain the database connection logic.
include('connectdb.php');

// Initialize variables for success or error messages.
$message_type = '';
$message_content = '';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize form data
    $s_id = $_POST['s_id'];
    $s_name = $_POST['s_name'];
    $s_address = $_POST['s_address'];
    $s_gpax = $_POST['s_gpax'];
    $f_id = $_POST['f_id'];

    // SQL query to insert new student data
    $sql_insert = "INSERT INTO student (s_id, s_name, s_address, s_gpax, f_id) VALUES (?, ?, ?, ?, ?)";
    
    // Prepare the statement to prevent SQL injection
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("sssid", $s_id, $s_name, $s_address, $s_gpax, $f_id);
    
    // Execute the statement
    if ($stmt->execute()) {
        $message_type = 'success';
        $message_content = 'เพิ่มข้อมูลนิสิตเรียบร้อยแล้ว!';
    } else {
        $message_type = 'danger';
        $message_content = 'เกิดข้อผิดพลาดในการเพิ่มข้อมูล: ' . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// SQL query to get all faculties for the dropdown menu
$sql_faculty = "SELECT f_id, f_name FROM faculty ORDER BY f_name ASC";
$result_faculty = $conn->query($sql_faculty);

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มเพิ่มข้อมูลนิสิต</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); /* Sweet pink to light blue gradient */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 1.5rem;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            max-width: 600px;
            width: 100%;
        }
        .form-control, .form-select {
            border-radius: 0.75rem;
            border-color: #ADD8E6;
        }
        .btn-primary {
            background-color: #FFC0CB;
            border-color: #FFC0CB;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #E6A8B8;
            border-color: #E6A8B8;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .alert {
            border-radius: 0.75rem;
        }
    </style>
</head>
<body>

<div class="card">
    <h3 class="card-title text-center mb-4">
        แบบฟอร์มเพิ่มข้อมูลนิสิต <br>
        <small class="text-muted">มหาวิทยาลัยมหาสารคาม</small>
    </h3>

    <?php if ($message_type && $message_content): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message_content; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="mb-3">
            <label for="s_id" class="form-label">รหัสนิสิต</label>
            <input type="text" class="form-control" id="s_id" name="s_id" required>
        </div>
        <div class="mb-3">
            <label for="s_name" class="form-label">ชื่อ - นามสกุล</label>
            <input type="text" class="form-control" id="s_name" name="s_name" required>
        </div>
        <div class="mb-3">
            <label for="s_address" class="form-label">ที่อยู่</label>
            <textarea class="form-control" id="s_address" name="s_address" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="s_gpax" class="form-label">เกรดเฉลี่ยสะสม (GPAX)</label>
            <input type="number" step="0.01" class="form-control" id="s_gpax" name="s_gpax" required>
        </div>
        <div class="mb-3">
            <label for="f_id" class="form-label">คณะ</label>
            <select class="form-select" id="f_id" name="f_id" required>
                <option value="">-- เลือกคณะ --</option>
                <?php
                if ($result_faculty->num_rows > 0) {
                    while($row = $result_faculty->fetch_assoc()) {
                        echo "<option value='" . $row["f_id"] . "'>" . $row["f_name"] . "</option>";
                    }
                }
                ?>
            </select>
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
        </div>
    </form>
</div>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

  