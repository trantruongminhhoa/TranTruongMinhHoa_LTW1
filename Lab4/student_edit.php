<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);
$errors = [];

if ($student !== null && $_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName    = trim($_POST["fullName"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $gender      = $_POST["gender"] ?? "";

    // Validation
    if ($studentCode === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    }
    if ($fullName === "") {
        $errors[] = "Họ và tên không được để trống.";
    }
    if ($phone !== "" && !preg_match('/^[0-9]{9,11}$/', $phone)) {
        $errors[] = "Số điện thoại phải gồm 9-11 chữ số.";
    }
    if (!in_array($gender, ["Nam", "Nữ"])) {
        $errors[] = "Giới tính không hợp lệ.";
    }

    // Giữ lại dữ liệu đã nhập để hiển thị lại trên form
    $student->studentCode = $studentCode;
    $student->fullName    = $fullName;
    $student->phone       = ($phone === "") ? null : $phone;
    $student->gender      = $gender;

    if (empty($errors)) {
        try {
            if ($studentDAO->update($student)) {
                header("Location: student_index.php");
                exit;
            }
            $errors[] = "Cập nhật sinh viên thất bại!";
        } catch (mysqli_sql_exception $e) {
            $errors[] = ($e->getCode() === 1062)
                ? "Mã sinh viên đã tồn tại!"
                : "Cập nhật sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <?php if ($student === null) { ?>
        <div class="alert alert-warning">
            Không tìm thấy thông tin sinh viên!
        </div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    <?php } else { ?>
        <h2 class="mb-4">Cập nhật sinh viên</h2>

        <?php if (!empty($errors)) { ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error) { ?>
                        <li><?= $error ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control"
                       value="<?= htmlspecialchars($student->studentCode) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullName" class="form-control"
                       value="<?= htmlspecialchars($student->fullName) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= htmlspecialchars($student->phone ?? "") ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Giới tính</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="Nam"
                           <?= $student->gender == "Nam" ? "checked" : "" ?>>
                    <label class="form-check-label">Nam</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="Nữ"
                           <?= $student->gender == "Nữ" ? "checked" : "" ?>>
                    <label class="form-check-label">Nữ</label>
                </div>
            </div>
            <button class="btn btn-primary">Lưu</button>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    <?php } ?>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>