<?php
$currentPage = basename($_SERVER['PHP_SELF']);

$pageTitle = $pageTitle ?? 'Trang chủ';

function navActive($files, $currentPage)
{
    return in_array($currentPage, (array) $files) ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Website PHP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href="assets/style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid flex-nowrap">
            <a class="navbar-brand d-flex align-items-center gap-2 flex-shrink-0" href="index.php">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="2" y="2" width="20" height="20" rx="5" fill="#0d6efd" />
                    <text x="12" y="16.5" text-anchor="middle" font-size="11" font-weight="700" fill="#fff"
                        font-family="Arial, sans-serif">P</text>
                </svg>
                <span>Website PHP</span>
            </a>

            <ul class="navbar-nav flex-row nav-scroll flex-grow-1">
                <li class="nav-item">
                    <a class="nav-link<?= navActive(['index.php'], $currentPage) ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= navActive(['about.php'], $currentPage) ?>" href="about.php">Giới thiệu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= navActive(['index2.php'], $currentPage) ?>" href="index2.php">Sinh viên</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= navActive(['form-get.php'], $currentPage) ?>" href="form-get.php">Form GET</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= navActive(['form-post.php'], $currentPage) ?>" href="form-post.php">Form POST</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Liên kết 3</a>
                </li>
            </ul>

            <form class="d-none d-md-flex flex-shrink-0" role="search">
                <input class="form-control me-2" type="search" placeholder="Nhập ..." aria-label="Search">
                <button class="btn btn-outline-success" type="submit">Tìm</button>
            </form>
        </div>
    </nav>