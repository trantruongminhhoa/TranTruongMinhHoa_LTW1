<?php
$pageTitle = "Biểu mẫu POST - Validation";

$classes = ["DH22CNTT1", "DH22CNTT2", "DH22CNTT3", "DH22CNTT4"];
$genders = ["1" => "Nam", "2" => "Nữ", "3" => "Khác"];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';

    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    $ageOptions = ["options" => ["min_range" => 18, "max_range" => 60]];
    if (filter_var($age, FILTER_VALIDATE_INT, $ageOptions) === false) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    if (!array_key_exists($gender, $genders)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    if (!in_array($mclass, $classes, true)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }
}

require __DIR__ . "/includes/header.php";
?>

<main class="container my-5 flex-grow-1">
    <section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2>Thông tin sinh viên</h2>
        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required>
            </div>
            <div class="mb-3">
                <label for="age">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age" required>
            </div>
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="d-block mb-1">Giới tính</label>
                <?php foreach ($genders as $value => $label): ?>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="gender<?= $value ?>"
                            value="<?= $value ?>" required>
                        <label class="form-check-label" for="gender<?= $value ?>"><?= $label ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mb-3">
                <label for="mclass">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="">-- Chọn lớp --</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= $class ?>"><?= $class ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>
        </form>
    </section>

    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger mx-auto" style="max-width: 500px;">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="card mt-4 mx-auto" style="max-width: 500px;">
                <div class="card-header bg-primary text-white">
                    Thông tin đã nhập
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th>Họ và tên</th>
                            <td><?= htmlspecialchars($fullname) ?></td>
                        </tr>
                        <tr>
                            <th>Tuổi</th>
                            <td><?= htmlspecialchars($age) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= htmlspecialchars($email) ?></td>
                        </tr>
                        <tr>
                            <th>Giới tính</th>
                            <td><?= htmlspecialchars($genders[$gender]) ?></td>
                        </tr>
                        <tr>
                            <th>Lớp</th>
                            <td><?= htmlspecialchars($mclass) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>