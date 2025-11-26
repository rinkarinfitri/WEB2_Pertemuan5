<?php
require_once "Product.php";
//buat objek
$produk = new Product("gucci", 80000000);
echo $produk->getNama();
echo "<br>";
echo $produk->getHarga();
