<?php include 'fungsi.php'?>
<html lang="id">
<head>
     <title>Data Guru</title>
     <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <!-- Title -->
     <h1 class="title">Daftar Guru</h1>
     <!-- Buttons / Tombol Logika -->
     <a href=""><button>Refresh</button></a>
     <a href="add.php"><button>Tambah / Add</button></a>
     <a href=""><button>Rubah / Change</button></a>
     <a href=""><button>Hapus / Erase</button></a>
     <!-- Data Table -->
     <table border="1">
          <tr>
               <th>no</th>
               <th>Nama Guru</th>
               <th>Jabatan</th>
               <th>Jenis Guru</th>
               <th>Mata Pelajaran</th>
          </tr>
          <?php
               $num = 1;
               foreach(tampil() as $data){
               ?>
               <tr>
                    <td><?= $num; ?></td>
                    <td><?= $data['Nama Guru'];?></td>
                    <td><?= $data['Jabatan'];?></td>
                    <td><?= $data['Jenis Guru'];?></td>
                    <td><?= $data['Mata Pelajaran'];?></td>
               </tr>
               <?php
               $num++;
          }
          ?>
     </table>
</body>
</html>