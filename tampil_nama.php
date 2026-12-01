<?php
include "koneksi.php";

if (isset($_GET['kode'])) {
    $bacatab = "SELECT * FROM nama_kelas WHERE kode = '".$_GET['kode']."'";
} else {
    $bacatab = "SELECT * FROM nama_kelas";
}

if($result = mysqli_query($link, $bacatab)){
    if(mysqli_num_rows($result) > 0){
        echo "<table border='1' width='70%' cellpadding='5' cellspacing='0'>";
            echo "<tr>";
                echo "<th>no</th>";
                echo "<th>kode</th>";
                echo "<th>kompetensi</th>";
                echo "<th>nis</th>";
                echo "<th>nama</th>";
                echo "<th>tahun_angkatan</th>";
                echo "<th>file_foto</th>";
            echo "</tr>";
            
            while($row = mysqli_fetch_array($result)){
                echo "<tr>";
                    echo "<td>" .                           $row['no'] . "</td>";
                    echo "<td>" .                           $row['kode'] . "</td>";
                    echo "<td>" .                           $row['kompetensi'] . "</td>";
                    echo "<td>" .                           $row['nis'] . "</td>";
                    echo "<td>" .                           $row['nama'] . "</td>";
                    echo "<td>" .                           $row['tahun_angkatan'] . "</td>";
                    echo "<td><img src='uploads/" .         $row['file_foto'] . "' width='100' height='100'></td>";
                echo "</tr>";
            }
        echo "</table>";

        mysqli_free_result($result);
    } else{
        echo "tidak bisa mencocokkan data.";
    }
} else{
    echo "ERROR: tidak bisa menjalankan query. " . mysqli_error($link);
}
?>