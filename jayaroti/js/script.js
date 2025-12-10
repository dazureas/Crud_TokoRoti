
const hamburger = document.querySelector(".hamburger")
const navMenu = document.querySelector(".nav-menu")
const header = document.querySelector(".header")


// menu toggle
hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active')
    navMenu.classList.toggle('active')
})

    // Fungsi JavaScript untuk menampilkan data produk
    function showProducts(products) {
        var productsContainer = document.getElementById('products-container');
        productsContainer.innerHTML = '';

        products.forEach(function (product) {
            var productCard = document.createElement('div');
            productCard.className = 'card';

            productCard.innerHTML = `
                <img src="${product.gambar_produk_path}" alt="${product.nama_produk}">
                <div class="card-body">
                    <h5>${product.nama_produk}</h5>
                    <p>${product.deskripsi}</p>
                    <p>Harga: ${product.harga}</p>
                    <p>Stok: ${product.stok}</p>
                </div>
            `;

            productsContainer.appendChild(productCard);
        });
    }

    // Fungsi untuk memuat data produk dari server
    function loadProducts(filter) {
        $.ajax({
            url: 'get_products.php', // Ganti dengan URL yang sesuai
            method: 'GET',
            data: { filter: filter },
            dataType: 'json',
            success: function (data) {
                showProducts(data);
            },
            error: function (error) {
                console.error('Error loading products:', error);
            }
        });
    }

    // Fungsi untuk memuat produk saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function () {
        loadProducts('terlaris'); // Menampilkan produk terlaris secara default
    });

    // Fungsi untuk memuat produk saat filter diubah
    function applyFilter() {
        var selectedFilter = document.getElementById('filterDropdown').value;
        loadProducts(selectedFilter);
    }

    // fungsi dropdown dinamis
    function updateFilter() {
        var selectedValue = document.getElementById('filterDropdown').value;
        var currentUrl = window.location.href;
        var baseUrl = currentUrl.split('?')[0];

        var newUrl = baseUrl + '?filter=' + selectedValue;

        window.location.href = newUrl;
    }

    // ajax produk
    $(document).ready(function() {
    // Fungsi untuk memuat konten produk menggunakan AJAX
    function loadProducts(filter) {
        $.ajax({
            url: 'sorting/load_products.php', // Ganti dengan file yang menangani logika memuat produk
            type: 'GET',
            data: { filter: filter },
            success: function(data) {
                $('.produk-container').html(data);
            },
            error: function() {
                alert('Terjadi kesalahan saat memuat produk.');
            }
        });
    }

    // Memuat produk pertama kali
    loadProducts($('#filterDropdown').val());

    // Menangani perubahan nilai dropdown
    $('#filterDropdown').change(function() {
        var selectedFilter = $(this).val();
        loadProducts(selectedFilter);
    });
});

// autoscroll
document.addEventListener('DOMContentLoaded', function () {
    var scrollButton = document.getElementById('scrollButton');

    scrollButton.addEventListener('click', function () {
        // Menggulir ke bagian bawah halaman dengan animasi
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});



function insertAndSort(numData) {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "insertAndSort.php?numData=" + numData, true);

    xhr.onload = function () {
        if (xhr.status == 200) {
            document.getElementById("resultMessage").innerHTML = xhr.responseText;
            // Refresh halaman untuk menampilkan data terbaru
            location.reload();
        } else {
            console.error("Error:", xhr.statusText);
        }
    };

    xhr.send();
}
