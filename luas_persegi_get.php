<h3>luas persegi</h3>
<form method="GET">
    <input type="text" name="sisi" placeholder="sisi"><br>
    <input type="text" name="sisi" placeholder="sisi"><br><button>Hitung</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $angka1 = $_GET['sisi'];
    $angka2 = $_GET['sisi'];
    //perkalian
    $hasil = $angka1 * $angka2;
    echo "luas persegi $hasil";

}