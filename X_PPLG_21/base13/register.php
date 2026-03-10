<?php include 'proses.php'; ?>
<html>
<head>
    <title>login dan register menggunakan mysql</title>
    <link rel="stylesheet" href="../kel12/style.css">
</head>
<body>
    <div class="container card" style="max-width:400px;margin-top:40px;">
    <h1 class="site-title" style="text-align:center;">Daftar</h1>
    <form action="" method="post">
        <div class="form-group">
            <label for="">Username</label>
            <input type="text" name="user_reg">
        </div>
        <div class="form-group">
            <label for="">Password</label>
            <input type="text" name="pass_reg">
        </div>
        <div class="form-actions">
            <input type="submit" name="dor" value="Register" class="btn">
        </div>
    </form>
    </div>
</body>
</html>

<!-- adalah pokoknya -->