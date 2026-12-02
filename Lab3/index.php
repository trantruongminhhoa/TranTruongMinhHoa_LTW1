<?php 
require_once __DIR__ . "/functions/common.php";
$products_C1 = [
    ["id" => "ROG001", "proname" => "ASUS ROG Strix G16 G614JV",         "quantity" => 12, "price" => 36990000],
    ["id" => "ROG002", "proname" => "ASUS ROG Zephyrus G14 GA403",       "quantity" => 8,  "price" => 44990000],
    ["id" => "ROG003", "proname" => "ASUS ROG Flow X13 GV302",           "quantity" => 5,  "price" => 39990000],
    ["id" => "ROG004", "proname" => "ASUS ROG Strix Scar 16 G634JZ",     "quantity" => 4,  "price" => 69990000],
    ["id" => "ROG005", "proname" => "ASUS ROG Zephyrus G16 GU605",       "quantity" => 6,  "price" => 58990000],
    ["id" => "ROG006", "proname" => "ASUS ROG Strix G18 G814JI",         "quantity" => 3,  "price" => 62990000],
    ["id" => "ROG007", "proname" => "ASUS ROG Flow Z13 GZ301",           "quantity" => 7,  "price" => 47990000],
    ["id" => "ROG008", "proname" => "ASUS ROG Strix G15 G513RC",         "quantity" => 15, "price" => 23990000],
    ["id" => "ROG009", "proname" => "ASUS ROG Zephyrus M16 GU604",       "quantity" => 5,  "price" => 52990000],
    ["id" => "ROG010", "proname" => "ASUS ROG Zephyrus Duo 16 GX650",    "quantity" => 2,  "price" => 89990000],
];
$products_C2 = [
    ["id" => "MSI001", "proname" => "MSI Katana 15 B13VFK",              "quantity" => 14, "price" => 25990000],
    ["id" => "MSI002", "proname" => "MSI Raider GE78 HX 14VHG",          "quantity" => 3,  "price" => 79990000],
    ["id" => "MSI003", "proname" => "MSI Stealth 16 AI Studio A1VGG",    "quantity" => 5,  "price" => 55990000],
    ["id" => "MSI004", "proname" => "MSI Cyborg 15 A12VF",               "quantity" => 18, "price" => 19990000],
    ["id" => "MSI005", "proname" => "MSI Thin GF63 12VE",                "quantity" => 20, "price" => 18490000],
    ["id" => "ACR001", "proname" => "Acer Nitro V ANV15-51",             "quantity" => 16, "price" => 21990000],
    ["id" => "ACR002", "proname" => "Acer Predator Helios 16 PH16-71",   "quantity" => 6,  "price" => 46990000],
    ["id" => "ACR003", "proname" => "Acer Predator Triton 14 PT14-51",   "quantity" => 4,  "price" => 42990000],
    ["id" => "ACR004", "proname" => "Acer Aspire 7 A715-76G",            "quantity" => 11, "price" => 16990000],
    ["id" => "ACR005", "proname" => "Acer Nitro 5 Tiger AN515-58",       "quantity" => 9,  "price" => 24990000],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <?php require __DIR__ . "/includes/header.php"; ?>
    <main class="container my-5">
        <section class="mb-5">
            <?php  showProductTable($products_C1, "Danh sách Loại C1");?>
        </section>
        <section class="mb-5">
            <?php  showProductTable($products_C2, "Danh sách Loại C2", "VNĐ", 2);?>
        </section>
    <?php for ($i = 1; $i <= 3; $i++): ?>
        <section class="mb-5">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p class="text-muted">
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe! Quasi repellat aliquid ex consequuntur quidem tenetur error ad similique, molestias non, iste exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptatibus facilis nobis et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quia quam nisi accusamus explicabo vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum. Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi dolorum explicabo. Harum in minima possimus!.
            </p>
        </section>
    <?php endfor; ?>
    </main>

    <?php require __DIR__ . "/includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>