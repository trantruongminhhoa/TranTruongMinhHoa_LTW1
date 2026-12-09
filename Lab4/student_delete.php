<?php
require_once __DIR__ . "/dao/StudentDAO.php";

// Chỉ chấp nhận POST và phải có id
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["id"])) {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$id = (int)$_POST["id"];
$message = "";

// Kiểm tra sinh viên có tồn tại không
$student = $studentDAO->getById($id);

if ($student === null) {
    $message = "Không tìm thấy sinh viên cần xóa!";
} else {
    try {
        if ($studentDAO->delete($id)) {
            header("Location: student_index.php");
            exit;
        }
        $message = "Xóa sinh viên thất bại!";
    } catch (mysqli_sql_exception $e) {
        $message = "Xóa sinh viên thất bại!";
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="alert alert-danger">
        <?= $message ?>
    </div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>