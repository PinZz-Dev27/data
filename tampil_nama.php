<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_devin";

$link = mysqli_connect($host, $user, $pass, $database);

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$filter_kompeten = '';
if (isset($kompeten) && $kompeten !== '') {
    $filter_kompeten = $kompeten;
} elseif (isset($_GET['kompeten']) && $_GET['kompeten'] !== '') {
    $filter_kompeten = $_GET['kompeten'];
}

if ($filter_kompeten !== '') {
    $filter_kompeten_escaped = mysqli_real_escape_string($link, $filter_kompeten);
    $sql = "SELECT * FROM nama_kelas WHERE kompeten = '$filter_kompeten_escaped'";
} else {
    $sql = "SELECT * FROM nama_kelas";
}

$result = mysqli_query($link, $sql);

if ($result) {

    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1' cellpadding='8' cellspacing='0'>";

        echo "<tr>";
        echo "<th>no</th>";
        echo "<th>kode</th>";
        echo "<th>kompetensi</th>";
        echo "<th>nis</th>";
        echo "<th>nama</th>";
        echo "<th>tahun_angkatan</th>";
        echo "<th>file_foto</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_array($result)) {

            echo "<tr>";
            echo "<td>" . htmlspecialchars($row[0]) . "</td>";
            echo "<td>" . htmlspecialchars($row[1]) . "</td>";
            echo "<td>" . htmlspecialchars($row[2]) . "</td>";
            echo "<td>" . htmlspecialchars($row[3]) . "</td>";
            echo "<td>" . htmlspecialchars($row[4]) . "</td>";
            echo "<td>" . htmlspecialchars($row[5]) . "</td>";
            echo "<td><img src='uploads/" . htmlspecialchars($row[6]) . "' width='100' height='100'></td>";
            echo "</tr>";
        }

        echo "</table>";

    } else {
        if ($filter_kompeten !== '') {
            echo "Data kompetensi " . htmlspecialchars($filter_kompeten) . "ga ketemu.";
        } else {
            echo "Data tidak ditemukan.";
        }
    }

} else {
    echo "ERROR: " . mysqli_error($link);
}

mysqli_close($link);
?>