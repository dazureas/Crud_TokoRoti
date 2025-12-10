<?php
include_once 'includes/functions.php';
include_once 'sorting/ProductSort.php';

function insertAndSortData($numData)
{
    // Mengukur waktu pemrosesan
    $executionTime = measureExecutionTime(function () use ($numData) {
        // Masukkan data ke database
        insertDummyData($numData);

        // Ambil data produk sebelum diurutkan
        $productsBefore = getProducts();

        // Hitung waktu proses algoritma quick sort (berdasarkan penjualan)
        ProductSort::quickSortBySales($productsBefore, 0, count($productsBefore) - 1);

        // Ambil data produk setelah diurutkan
        $productsAfter = getProducts();

        // Tampilkan data produk sebelum dan sesudah diurutkan (misalnya nama produk)
        // echo "<h3>Data Produk Sebelum Diurutkan:</h3>";
        // foreach ($productsBefore as $product) {
        //     echo $product['name'] . "<br>";
        // }

        echo "<h3>Data Produk Setelah Diurutkan:</h3>";
        foreach ($productsAfter as $product) {
            echo $product['name'] . "<br>";
        }
    });

    // Tampilkan waktu pemrosesan
    echo "Waktu pemrosesan: " . number_format($executionTime, 4) . " detik";
}

// Panggil fungsi dengan jumlah data yang diinginkan
if (isset($_GET['numData'])) {
    $numData = intval($_GET['numData']);
    insertAndSortData($numData);
} else {
    echo "Jumlah data tidak valid.";
}
?>