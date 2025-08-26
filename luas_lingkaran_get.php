<h3>luas lingkaran</h3>
<form method="GET">
    <input type="text" name="jari-jari" placeholder="jari-jari"><br><button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $angka1 = $_GET['jari-jari'];
    //perkalian
    $hasil = 3.14 * $angka1;
    echo "luas lingkaran $hasil";

}