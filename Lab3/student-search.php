<?php
$pageTitle = "Tìm kiếm sinh viên";

require_once __DIR__ . "/classes/Student.php";

$classes = ["DH22CNTT1", "DH22CNTT2", "DH22CNTT3", "DH22CNTT4"];
$genders = ["Nam", "Nữ"];

$students = [
    new Student("SV001", "Nguyễn Văn An",   "Nam", 2005, 8.5, 9.0, 7.5, "DH22CNTT1"),
    new Student("SV002", "Trần Thị Bích",   "Nữ",  2004, 9.0, 8.0, 9.5, "DH22CNTT1"),
    new Student("SV003", "Lê Văn Cường",    "Nam", 2005, 7.5, 8.0, 8.5, "DH22CNTT2"),
    new Student("SV004", "Phạm Thị Dung",   "Nữ",  2006, 6.5, 7.5, 8.0, "DH22CNTT2"),
    new Student("SV005", "Hoàng Văn Em",    "Nam", 2005, 8.0, 8.5, 9.0, "DH22CNTT3"),
    new Student("SV006", "Võ Thị Phương",   "Nữ",  2003, 9.5, 9.5, 10.0, "DH22CNTT3"),
    new Student("SV007", "Đặng Minh Quân",  "Nam", 2004, 5.0, 6.0, 5.5, "DH22CNTT4"),
    new Student("SV008", "Bùi Thị Hà",      "Nữ",  2006, 4.0, 3.5, 4.5, "DH22CNTT4"),
    new Student("SV009", "Ngô Thanh Sơn",   "Nam", 2005, 7.0, 6.5, 7.5, "DH22CNTT1"),
    new Student("SV010", "Đỗ Thị Thu",      "Nữ",  2004, 8.5, 7.0, 9.0, "DH22CNTT2"),
    new Student("SV011", "Nguyễn Thị Lan",  "Nữ",  2005, 7.5, 8.5, 8.0, "DH22CNTT3"),
    new Student("SV012", "Trần Văn Nam",    "Nam", 2003, 6.0, 7.0, 6.5, "DH22CNTT4"),
];

$name = isset($_GET['name']) && is_string($_GET['name']) ? trim($_GET['name']) : '';
$gender = isset($_GET['gender']) && is_string($_GET['gender']) ? $_GET['gender'] : '';
$mclass = isset($_GET['mclass']) && is_string($_GET['mclass']) ? $_GET['mclass'] : '';

$errors = [];

if (mb_strlen($name) > 50) {
    $errors[] = "Họ tên tìm kiếm không được quá 50 ký tự.";
}

if ($gender !== '' && !in_array($gender, $genders, true)) {
    $errors[] = "Giới tính không hợp lệ.";
}

if ($mclass !== '' && !in_array($mclass, $classes, true)) {
    $errors[] = "Lớp không hợp lệ.";
}

$results = [];

if (count($errors) == 0) {
    foreach ($students as $student) {
        if ($name !== '' && mb_stripos($student->fullName, $name) === false) {
            continue;
        }
        if ($gender !== '' && $student->gender !== $gender) {
            continue;
        }
        if ($mclass !== '' && $student->className !== $mclass) {
            continue;
        }
        $results[] = $student;
    }
}

require __DIR__ . "/includes/header.php";
?>

<main class="container my-5 flex-grow-1">
    <section class="mb-4 shadow p-3">
        <h3 class="mb-3">Tìm kiếm sinh viên</h3>
        <form action="student-search.php" method="get">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="name" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="name" name="name"
                        value="<?= htmlspecialchars($name) ?>" placeholder="Nhập họ tên cần tìm">
                </div>
                <div class="col-md-4">
                    <label for="gender" class="form-label">Giới tính</label>
                    <select class="form-select" id="gender" name="gender">
                        <option value="">Tất cả</option>
                        <?php foreach ($genders as $g): ?>
                            <option value="<?= $g ?>" <?= $gender === $g ? 'selected' : '' ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="mclass" class="form-label">Lớp</label>
                    <select class="form-select" id="mclass" name="mclass">
                        <option value="">Tất cả</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c ?>" <?= $mclass === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                <a href="student-search.php" class="btn btn-secondary">Xóa bộ lọc</a>
            </div>
        </form>
    </section>

    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Tìm thấy <strong><?= count($results) ?></strong> sinh viên.
        </div>

        <?php if (count($results) == 0): ?>
            <div class="alert alert-warning">
                Không tìm thấy sinh viên phù hợp với điều kiện tìm kiếm.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>STT</th>
                            <th>Mã SV</th>
                            <th>Họ tên</th>
                            <th>Giới tính</th>
                            <th>Lớp</th>
                            <th>Năm sinh</th>
                            <th>Điểm TB</th>
                            <th>Xếp loại</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $index => $student): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($student->studentId) ?></td>
                                <td><?= htmlspecialchars($student->fullName) ?></td>
                                <td><?= htmlspecialchars($student->gender) ?></td>
                                <td><?= htmlspecialchars($student->className) ?></td>
                                <td><?= $student->birthYear ?></td>
                                <td><?= $student->getAverage() ?></td>
                                <td><?= $student->getRank() ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>