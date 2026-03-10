<?php include "fungsi.php";?>
<html lang="id">
<head>
     <title>Penambahan</title>
     <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <!-- Desain modern dengan class style.css -->
     <div class="container card" style="max-width:500px;margin-top:40px;">
     <h1 class="site-title" style="text-align:center;">Penambahan / Add</h1>
     <form action="" method="get">
          <div class="form-group">
               <label>Nama Guru : </label>
               <input type="text" name="name" id="" placeholder="Cth : Chelsey">
          </div>
          <div class="form-group">
               <label>Jabatan : </label>
               <input type="text" name="status" id="" placeholder="Cth : Guru">
          </div>
          <div class="form-group">
               <label>Jenis Guru : </label>
               <input type="text" name="type" id="" placeholder="Cth : Guru Substitusi">
          </div>
          <div class="form-group">
               <label>Mata Pelajaran : </label>
               <input type="text" name="subject" id="" placeholder="Cth : Matematika">
          </div>
          <div class="form-actions">
               <input type="submit" value="Masukan" name="tambah" class="btn">
          </div>
     </form>
     </div>
     <!-- Kode lama tetap ada di bawah untuk referensi -->
     <!--
     <h1>Penambahan / Add</h1>
     <form action="" method="get">
          <label>Nama Guru : </label>
          <input type="text" name="name" id="" placeholder="Cth : Chelsey">
          <br>
          <label>Jabatan : </label>
          <input type="text" name="status" id="" placeholder="Cth : Guru">
          <br>
          <label>Jenis Guru : </label>
          <input type="text" name="type" id="" placeholder="Cth : Guru Substitusi">
          <br>
          <label>Mata Pelajaran : </label>
          <input type="text" name="subject" id="" placeholder="Cth : Matematika">
          <br>
          <input type="button" value="Masukan" name="tambah">          
     </form>
     -->
</body>
</html>


<?php
if (cek_data("tambah") == "tambah") {
     tambah(cek_data("name"), cek_data("status"), cek_data("type"), cek_data("subject"));
}
?>