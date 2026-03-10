<?php include 'proses.php'; 
if (cek_data_get("status") == "imigran"){
    echo "
    <script>
    alert('JANGAN MASUK, ANDA ILEGAL!');
    </script>
    ";
}
?>
<html>
    <head>
        <title>Login dan Register menggunakan MySql</title>
        <link rel="stylesheet" href="../kel12/style.css">
    </head>
    <body>
        <div class="container card" style="max-width:400px;margin-top:40px;">
        <h1 class="site-title" style="text-align:center;">Login</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="">Username</label>
                <input type="text" name="user">
            </div>
            <div class="form-group">
                <label for="">Password</label>
                <input type="password" name="pass">
            </div>
            <div class="form-actions">
                <input type="submit" name="dor" value="Login" class="btn">
            </div>
        </form>
        <h2 style="text-align:center;font-size:1em;">Tidak punya akun? buat <a href="register.php" class="link">disini</a></h2>
        </div>
    </body>
</html>