<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan</title>
</head>
<body>
    <!-- navigation -->
    <?php include "./view/utils/navbar.utils.php"; ?>

    <!-- mencari produk via url -->
     <?php $products->find(); ?>

    <!-- semua produk -->
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>    
            <th>Stok</th>
        </tr>
        <?php $products->show(); ?>
    </table>
    
</body>
</html>