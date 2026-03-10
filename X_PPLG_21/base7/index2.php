<?php

function cek_data($data){
    // jika isset sudah benar maka
    // kembalikan nilainya
    // lainnya, kembalikan "belum ada umurnya"
    if (isset($_GET[$data]) == true){
        echo $_GET[$data];
    } else {
        echo "belum ada umurnya";
    }
}

?>
<html>
    <head>
        <title>Cek Umur</title>
    </head>
    <body>
    <h1>
    <?php cek_data('umur');?>
    </h1>
    <form action="" method="get">
            <label>Umur</label>
            <input type="number" name="umur">
            <input type="submit" value="Cek Umur">
        </form>
    </body>
</html>