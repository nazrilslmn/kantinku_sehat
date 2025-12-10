<?php
require_once 'config.php';

// Fetch all products
$query = "SELECT * FROM products ORDER BY id ASC";
$products = mysqli_query($conn, $query);

// Check if user is logged in
$isLoggedIn = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Produk - Kantin Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #00A651;
            --dark-green: #008C45;
            --cream: #FFF8E7;
        }
        
        body {
            background-color: var(--cream);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        
        .banner {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }
        
        .banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .banner h1 {
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .btn-banner {
            background: white;
            color: var(--primary-green);
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            border: none;
            transition: transform 0.3s;
        }
        
        .btn-banner:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: #ccc;
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #FF6B35;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .badge-sale {
            background: #FF6B35;
        }
        
        .badge-discount {
            background: #FFA500;
        }
        
        .product-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: #333;
        }
        
        .product-type {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .product-size {
            color: #999;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }
        
        .product-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 15px;
        }
        
        .product-stock {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }
        
        .btn-add {
            background: var(--primary-green);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px;
            font-weight: 600;
            width: 100%;
            transition: background 0.3s;
            margin-top: auto;
        }
        
        .btn-add:hover {
            background: var(--dark-green);
        }
        
        .cart-badge {
            background: #FF6B35;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 0.85rem;
            margin-left: 5px;
        }
        
        .btn-auth {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-auth:hover {
            background: white;
            color: var(--primary-green);
        }
        
        .btn-logout {
            background: rgba(255, 107, 53, 0.3);
            color: white;
            border: 2px solid white;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background: #FF6B35;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="menu.php">
                <i class="fas fa-store me-2"></i>Kantin Sehat
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <?php if ($isLoggedIn): ?>
                    <span class="text-white">
                        <i class="fas fa-user me-2"></i>
                        Halo, <strong><?php echo $_SESSION['username']; ?></strong>
                    </span>
                    <?php if ($_SESSION['username'] === 'admin'): ?>
                        <a href="admin_dashboard.php" class="btn btn-auth">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    <?php endif; ?>
                    <a href="transaksi.php" class="btn btn-light">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Keranjang
                        <span class="cart-badge" id="cartCount">0</span>
                    </a>
                    <a href="logout.php" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                <?php else: ?>
                    <a href="transaksi.php" class="btn btn-light">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Keranjang
                        <span class="cart-badge" id="cartCount">0</span>
                    </a>
                    <a href="login.php" class="btn btn-auth">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                    <a href="register.php" class="btn btn-auth">
                        <i class="fas fa-user-plus me-2"></i>Daftar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Banner -->
    <div class="banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1>Dapatkan Gratis Ongkir</h1>
                    <h1>untuk Belanja Rp200.000</h1>
                    <p class="mt-3 mb-4">Pesan sekarang dan nikmati promo menarik dari Kantin Sehat!</p>
                    <button class="btn btn-banner" onclick="scrollToProducts()">
                        <i class="fas fa-shopping-bag me-2"></i>Belanja Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Products -->
    <div class="container" id="products">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fas fa-th me-2"></i>Semua Produk</h3>
            <div class="d-flex gap-2">
                <select class="form-select" style="width: auto;" id="filterCategory">
                    <option value="">Semua Kategori</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Snack">Snack</option>
                </select>
                <select class="form-select" style="width: auto;" id="sortBy">
                    <option value="">Sort by</option>
                    <option value="price-asc">Harga: Rendah ke Tinggi</option>
                    <option value="price-desc">Harga: Tinggi ke Rendah</option>
                    <option value="name-asc">Nama A-Z</option>
                </select>
            </div>
        </div>

        <div class="row" id="productList">
            <?php 
            $badges = ['Sale', 'Discount', '', 'Sale', 'Discount'];
            $i = 0;
            while ($product = mysqli_fetch_assoc($products)): 
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 product-item" 
                 data-category="<?php echo $product['jenis']; ?>"
                 data-price="<?php echo $product['harga']; ?>"
                 data-name="<?php echo $product['nama']; ?>">
                <div class="product-card">
                    <div class="position-relative">
                        <div class="product-image">
                            <i class="fas fa-image"></i>
                        </div>
                        <?php if (!empty($badges[$i % 5])): ?>
                            <span class="product-badge badge-<?php echo strtolower($badges[$i % 5]); ?>">
                                <?php echo $badges[$i % 5]; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="product-body">
                        <div class="product-name"><?php echo $product['nama']; ?></div>
                        <div class="product-type">
                            <i class="fas fa-tag me-1"></i><?php echo $product['jenis']; ?>
                        </div>
                        <div class="product-size">
                            <i class="fas fa-box me-1"></i><?php echo $product['ukuran']; ?>
                        </div>
                        <div class="product-stock">
                            <i class="fas fa-cubes me-1"></i>Stok: <?php echo $product['stok']; ?>
                        </div>
                        <div class="product-price">
                            Rp<?php echo number_format($product['harga'], 0, ',', '.'); ?>
                        </div>
                        <button class="btn btn-add" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['nama']); ?>', <?php echo $product['harga']; ?>)">
                            <i class="fas fa-plus-circle me-2"></i>Pilih
                        </button>
                    </div>
                </div>
            </div>
            <?php 
            $i++;
            endwhile; 
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cart management
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        function updateCartCount() {
            const count = cart.reduce((sum, item) => sum + item.qty, 0);
            document.getElementById('cartCount').textContent = count;
        }
        
        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.qty++;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    qty: 1
                });
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            
            // Show notification
            alert(`${name} berhasil ditambahkan ke keranjang!`);
        }
        
        function scrollToProducts() {
            document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
        }
        
        // Filter and Sort functionality
        const filterCategory = document.getElementById('filterCategory');
        const sortBy = document.getElementById('sortBy');
        const productList = document.getElementById('productList');
        
        function filterAndSort() {
            const category = filterCategory.value;
            const sort = sortBy.value;
            const items = Array.from(document.querySelectorAll('.product-item'));
            
            // Filter
            items.forEach(item => {
                if (category === '' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Sort
            const visibleItems = items.filter(item => item.style.display !== 'none');
            
            if (sort === 'price-asc') {
                visibleItems.sort((a, b) => parseInt(a.dataset.price) - parseInt(b.dataset.price));
            } else if (sort === 'price-desc') {
                visibleItems.sort((a, b) => parseInt(b.dataset.price) - parseInt(a.dataset.price));
            } else if (sort === 'name-asc') {
                visibleItems.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
            }
            
            // Re-append sorted items
            visibleItems.forEach(item => productList.appendChild(item));
        }
        
        filterCategory.addEventListener('change', filterAndSort);
        sortBy.addEventListener('change', filterAndSort);
        
        // Initialize cart count on page load
        updateCartCount();
    </script>
</body>
</html>