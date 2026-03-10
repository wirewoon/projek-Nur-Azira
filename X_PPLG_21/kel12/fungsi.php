<?php
function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "kel_12",
    );
    return $koneksi;
    
}
function tambah($data1,$data2,$data3,$data4){
    $query = "INSERT INTO data_guru(`Nama Guru`, `Jabatan`, `Jenis Guru`, `Mata Pelajaran`) VALUES ('$data1','$data2','$data3','$data4')";
    mysqli_query(db(),$query);
    ?>
          <script>
               alert("Data telah ditambahkan!");
          </script>
    <?php
}

function rubah($id, $data_baru1, $data_baru2, $data_baru3, $data_baru4){
    $query = "UPDATE `data_guru` SET `Nama Guru`='$data_baru1',`Jabatan`='$data_baru2',`Jenis Guru`='$data_baru3',`Mata Pelajaran`='$data_baru4' WHERE 'no' = '$id'";
    mysqli_query(db(),$query);
    ?>
          <script>
               alert("Data telah dirubah!");
               location.href = "index.php";
          </script>
    <?php
}

function tampil(){
     $query = "SELECT * FROM data_guru";
     $source = mysqli_query(db(),$query);
     return $source;
}
function cek_data($data){
     if(isset($_GET[$data]) == true){
          if($_GET[$data] == null){
               return 0;
          }else{
               return $_GET[$data];
          }
     }else{
          return 0;
     }
}
function hapus($data){
    $query = "DELETE FROM data_guru WHERE Nama = '$data'";
    mysqli_query(db(), $query);
}
?>

// buat halaman baru untuk mata pelajaran, isinya ada nomor sama mapel 
// isi si mapel ini dibuat drop down 
// terus buat kalo ada guru yg ngirim mapel yang sama itu gakbisa, karena udah adaa