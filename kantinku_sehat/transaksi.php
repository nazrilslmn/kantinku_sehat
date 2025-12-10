<?php
require_once 'config.php';

// Check if user is logged in, if not redirect to login with return URL
if (!isLoggedIn()) {
    header('Location: login.php?redirect=transaksi');
    exit();
}

// Handle transaction submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_transaction'])) {
    $cartData = json_decode($_POST['cart_data'], true);
    
    if (!empty($cartData)) {
        $success = true;
        
        foreach ($cartData as $item) {
            $product_id = intval($item['id']);
            $qty = intval($item['qty']);
            $total = floatval($item['price']) * $qty;
            $user_id = intval($_SESSION['user_id']);
            
            $query = "INSERT INTO transactions (user_id, product_id, qty, total) VALUES ($user_id, $product_id, $qty, $total)";
            
            if (!mysqli_query($conn, $query)) {
                $success = false;
                break;
            }
        }
        
        if ($success) {
            echo "<script>
                alert('Transaksi berhasil disimpan!');
                localStorage.removeItem('cart');
                window.location.href = 'menu.php';
            </script>";
            exit();
        } else {
            $error = "Gagal menyimpan transaksi!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Kantin Sehat</title>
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
        
        .container-main {
            margin-top: 40px;
            margin-bottom: 40px;
        }
        
        .transaction-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .card-header-custom {
            border-bottom: 2px solid var(--cream);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        .card-header-custom h4 {
            color: var(--dark-green);
            font-weight: 700;
            margin: 0;
        }
        
        .cart-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
        }
        
        .cart-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .item-info h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .item-price {
            color: var(--primary-green);
            font-weight: 600;
            font-size: 1rem;
        }
        
        .qty-control {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .qty-btn {
            background: var(--primary-green);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .qty-btn:hover {
            background: var(--dark-green);
            transform: scale(1.1);
        }
        
        .qty-display {
            font-size: 1.2rem;
            font-weight: 600;
            min-width: 40px;
            text-align: center;
        }
        
        .btn-remove {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 15px;
            transition: all 0.3s;
        }
        
        .btn-remove:hover {
            background: #c82333;
            transform: scale(1.05);
        }
        
        .summary-card {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            position: sticky;
            top: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        
        .summary-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .summary-total {
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .btn-checkout {
            background: white;
            color: var(--primary-green);
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-weight: 700;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s;
        }
        
        .btn-checkout:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .btn-back {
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
        
        .btn-back:hover {
            background: white;
            color: var(--primary-green);
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-cart i {
            font-size: 80px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .empty-cart h4 {
            color: #666;
            margin-bottom: 20px;
        }
        
        .user-info-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            font-weight: 700;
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
                <span class="text-white">
                    <i class="fas fa-user me-2"></i>
                    Halo, <strong><?php echo $_SESSION['username']; ?></strong>
                </span>
                <a href="menu.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Menu
                </a>
                <a href="logout.php" class="btn btn-back">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container container-main">
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="transaction-card">
                    <div class="user-info-card">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: #333;">
                                <?php echo $_SESSION['username']; ?>
                            </div>
                            <div style="font-size: 0.9rem; color: #666;">
                                <i class="fas fa-check-circle me-1" style="color: var(--primary-green);"></i>
                                Akun Terverifikasi
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-header-custom">
                        <h4><i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja</h4>
                    </div>
                    
                    <div id="cartItems">
                        <!-- Cart items will be loaded here by JavaScript -->
                    </div>
                    
                    <div id="emptyCart" class="empty-cart" style="display: none;">
                        <i class="fas fa-shopping-cart"></i>
                        <h4>Keranjang Belanja Kosong</h4>
                        <p class="text-muted">Silakan pilih produk dari menu untuk melakukan transaksi</p>
                        <a href="menu.php" class="btn btn-primary mt-3" style="background: var(--primary-green); border: none;">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Menu
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Summary -->
            <div class="col-lg-4">
                <div class="summary-card">
                    <h4 class="mb-4">
                        <i class="fas fa-receipt me-2"></i>Ringkasan Belanja
                    </h4>
                    
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">Rp0</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Total Item</span>
                        <span id="totalItems">0</span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span id="grandTotal">Rp0</span>
                    </div>
                    
                    <form method="POST" id="checkoutForm">
                        <input type="hidden" name="cart_data" id="cartData">
                        <button type="submit" name="submit_transaction" class="btn btn-checkout" id="btnCheckout">
                            <i class="fas fa-check-circle me-2"></i>Simpan Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        function formatRupiah(amount) {
            return 'Rp' + amount.toLocaleString('id-ID');
        }
        
        function updateCart() {
            const cartItemsDiv = document.getElementById('cartItems');
            const emptyCartDiv = document.getElementById('emptyCart');
            
            if (cart.length === 0) {
                cartItemsDiv.style.display = 'none';
                emptyCartDiv.style.display = 'block';
                document.getElementById('btnCheckout').disabled = true;
                return;
            }
            
            cartItemsDiv.style.display = 'block';
            emptyCartDiv.style.display = 'none';
            document.getElementById('btnCheckout').disabled = false;
            
            cartItemsDiv.innerHTML = cart.map((item, index) => `
                <div class="cart-item">
                    <div class="item-info">
                        <h5>${item.name}</h5>
                        <div class="item-price">${formatRupiah(item.price)} × ${item.qty} = ${formatRupiah(item.price * item.qty)}</div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="qty-control">
                            <button class="qty-btn" onclick="decreaseQty(${index})">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="qty-display">${item.qty}</span>
                            <button class="qty-btn" onclick="increaseQty(${index})">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <button class="btn-remove" onclick="removeItem(${index})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('');
            
            updateSummary();
        }
        
        function updateSummary() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
            
            document.getElementById('subtotal').textContent = formatRupiah(subtotal);
            document.getElementById('totalItems').textContent = totalItems;
            document.getElementById('grandTotal').textContent = formatRupiah(subtotal);
            
            // Update hidden form data
            document.getElementById('cartData').value = JSON.stringify(cart);
        }
        
        function increaseQty(index) {
            cart[index].qty++;
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCart();
        }
        
        function decreaseQty(index) {
            if (cart[index].qty > 1) {
                cart[index].qty--;
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCart();
            }
        }
        
        function removeItem(index) {
            if (confirm('Hapus item ini dari keranjang?')) {
                cart.splice(index, 1);
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCart();
            }
        }
        
        // Initialize cart on page load
        updateCart();
        
        // Handle form submission
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            if (cart.length === 0) {
                e.preventDefault();
                alert('Keranjang belanja masih kosong!');
            }
        });
    </script>
</body>
</html>