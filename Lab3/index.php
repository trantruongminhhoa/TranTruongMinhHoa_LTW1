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