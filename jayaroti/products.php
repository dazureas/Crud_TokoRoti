<?php
include 'includes/Database.php';
include 'sorting/ProductSort.php';
include 'templates/header.php';
include 'includes/getProducts.php';

// initialize $filter
$filter = 'terlaris';
// Logika pengurutan berdasarkan dropdown
if (isset($_GET['filter'])) {
    $filter = $_GET['filter'];
    if ($filter === 'terlaris') {
        ProductSort::quickSortBySales($products, 0, count($products) - 1);
    } elseif ($filter === 'termurah') {
        ProductSort::quickSortByPrice($products, 0, count($products) - 1);
    }
}

?>
<!-- Display -->
<section class="display">
<div class="container">
    <h2 align="center">Kumpulan Produk di <font color="brown">Jaya Bakery</font></h2>
    <p align="center">Dengan bahan-bahan pilihan dan resep yang sempurna, kue unik ini tercipta bak sebuah mahakarya.</p>
</div>
</section>
<!-- end display -->
<!-- dropdown filter -->
<div class="dropdown container row ai-center justify-content-center gap-1">
    <label for="filterDropdown">Urutkan Berdasarkan:</label>
    <div class="custom-dropdown">
        <select id="filterDropdown" name="filter">
            <option value="terlaris">Terlaris</option>
            <option value="termurah">Termurah</option>
        </select>
    <div class="arrow">&#9662;</div>
    </div>
</div>
<!-- akhir dropdown filter -->
<div class="gallery-produk">
    <div class="produk-container">
        <!-- produk akan dimuat disini -->
    </div>
</div>
<!-- akhir produk terlaris -->
<a href="https://api.whatsapp.com/send/?phone=%2B6282269937010&text&type=phone_number&app_absent=0" id="whatsapp" class="fa-brands fa-whatsapp"></a>
<?php include 'templates/footer.php'; ?>