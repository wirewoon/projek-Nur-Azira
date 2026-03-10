<?php include 'system.php'; //include= mencegah app jalan jika ada error ?>
<?php //require = mau error mau engga tetep jalan app nya ?>
<html>
    <head>
        <title>Luas Lingkaran</title>
    </head>
    <body>
        <h1>jari-jari = <?= cek_data("jari-jari");?> </h1>
        <h1>Hasil = <?= luas_lingkaran("jari-jari"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>jari-jari</label>
            <input type="number" name="jari-jari">
            <input type="submit" value="Hasil">
        </form>
    </body>
</html>