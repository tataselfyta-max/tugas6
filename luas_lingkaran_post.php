<h3>luas lingkaran</h3>
<form method="POST">
    <input type="text" name="jari-jari" placeholder="jari-jari"><br><button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $angka1 = $_POST['jari-jari'];
    //perkalian
    $hasil = 3.14 * $angka1;
    echo "luas lingkaran $hasil";

}