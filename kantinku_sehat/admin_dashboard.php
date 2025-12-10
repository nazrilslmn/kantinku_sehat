<?php
require_once 'config.php';
requireLogin();

// Check if user is admin
if ($_SESSION['username'] !== 'admin') {
    header('Location: menu.php');
    exit();
}

// Handle product operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
        $ukuran = mysqli_real_escape_string($conn, $_POST['ukuran']);
        $harga = intval($_POST['harga']);
        $stok = intval($_POST['stok']);
        
        $query = "INSERT INTO products (nama, jenis, ukuran, harga, stok) VALUES ('$nama', '$jenis', '$ukuran', $harga, $stok)";
        if (mysqli_query($conn, $query)) {
            $success = "Produk berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan produk!";
        }
    }
    
    if (isset($_POST['update_stock'])) {
        $id = intval($_POST['product_id']);
        $stok = intval($_POST['stok']);
        
        $query = "UPDATE products SET stok = $stok WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            $success = "Stok berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate stok!";
        }
    }
    
    if (isset($_POST['delete_product'])) {
        $id = intval($_POST['product_id']);
        
        $query = "DELETE FROM products WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            $success = "Produk berhasil dihapus!";
        } else {
            $error = "Gagal menghapus produk!";
        }
    }
    
    if (isset($_POST['update_product'])) {
        $id = intval($_POST['product_id']);
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
        $ukuran = mysqli_real_escape_string($conn, $_POST['ukuran']);
        $harga = intval($_POST['harga']);
        $stok = intval($_POST['stok']);
        
        $query = "UPDATE products SET nama='$nama', jenis='$jenis', ukuran='$ukuran', harga=$harga, stok=$stok WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            $success = "Produk berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate produk!";
        }
    }
}

// Fetch products
$query = "SELECT * FROM products ORDER BY id ASC";
$products = mysqli_query($conn, $query);

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_products,
    SUM(stok) as total_stock,
    (SELECT COUNT(*) FROM transactions) as total_transactions,
    (SELECT SUM(total) FROM transactions) as total_revenue
    FROM products";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $stats_query));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kantin Sehat</title>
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
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin-bottom: 15px;
        }
        
        .stats-green { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); }
        .stats-blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stats-orange { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .stats-purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stats-label {
            color: #666;
            font-size: 0.95rem;
        }
        
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .card-header-custom {
            border-bottom: 2px solid var(--cream);
            padding-bottom: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-header-custom h4 {
            color: var(--dark-green);
            font-weight: 700;
            margin: 0;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            color: white;
            transition: transform 0.3s;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 166, 81, 0.3);
        }
        
        .table-custom {
            background: white;
        }
        
        .table-custom thead {
            background: var(--cream);
            font-weight: 600;
        }
        
        .table-custom tbody tr {
            transition: background 0.3s;
        }
        
        .table-custom tbody tr:hover {
            background: #f8f9fa;
        }
        
        .badge-stock {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .stock-high { background: #d4edda; color: #155724; }
        .stock-medium { background: #fff3cd; color: #856404; }
        .stock-low { background: #f8d7da; color: #721c24; }
        
        .btn-action {
            padding: 5px 10px;
            border-radius: 5px;
            border: none;
            margin: 0 2px;
            transition: transform 0.2s;
        }
        
        .btn-action:hover {
            transform: scale(1.1);
        }
        
        .btn-edit {
            background: #ffc107;
            color: white;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-stock {
            background: #17a2b8;
            color: white;
        }
        
        .modal-header-custom {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
        }
        
        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(0, 166, 81, 0.25);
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
        }
        
        .btn-back:hover {
            background: white;
            color: var(--primary-green);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">
                <i class="fas fa-store me-2"></i>Admin Dashboard - Kantin Sehat
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-white">
                    <i class="fas fa-user-shield me-2"></i>
                    Admin: <strong><?php echo $_SESSION['username']; ?></strong>
                </span>
                <a href="menu.php" class="btn btn-back">
                    <i class="fas fa-store me-2"></i>Lihat Toko
                </a>
                <a href="logout.php" class="btn btn-back">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container container-main">
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon stats-green">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stats-number"><?php echo $stats['total_products']; ?></div>
                    <div class="stats-label">Total Produk</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon stats-blue">
                        <i class="fas fa-cubes"></i>
                    </div>
                    <div class="stats-number"><?php echo $stats['total_stock']; ?></div>
                    <div class="stats-label">Total Stok</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon stats-orange">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stats-number"><?php echo $stats['total_transactions']; ?></div>
                    <div class="stats-label">Total Transaksi</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon stats-purple">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stats-number">Rp<?php echo number_format($stats['total_revenue'], 0, ',', '.'); ?></div>
                    <div class="stats-label">Total Pendapatan</div>
                </div>
            </div>
        </div>

        <!-- Product Management -->
        <div class="content-card">
            <div class="card-header-custom">
                <h4><i class="fas fa-boxes me-2"></i>Manajemen Produk</h4>
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Jenis</th>
                            <th>Ukuran</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($products, 0);
                        while ($product = mysqli_fetch_assoc($products)): 
                            $stockClass = $product['stok'] > 20 ? 'stock-high' : ($product['stok'] > 10 ? 'stock-medium' : 'stock-low');
                            $stockText = $product['stok'] > 20 ? 'Stok Aman' : ($product['stok'] > 10 ? 'Stok Sedang' : 'Stok Menipis');
                        ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td><strong><?php echo $product['nama']; ?></strong></td>
                            <td><?php echo $product['jenis']; ?></td>
                            <td><?php echo $product['ukuran']; ?></td>
                            <td>Rp<?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                            <td><strong><?php echo $product['stok']; ?></strong></td>
                            <td>
                                <span class="badge-stock <?php echo $stockClass; ?>">
                                    <?php echo $stockText; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-action btn-stock" onclick="openStockModal(<?php echo $product['id']; ?>, '<?php echo addslashes($product['nama']); ?>', <?php echo $product['stok']; ?>)">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <button class="btn btn-action btn-edit" onclick="openEditModal(<?php echo $product['id']; ?>, '<?php echo addslashes($product['nama']); ?>', '<?php echo $product['jenis']; ?>', '<?php echo $product['ukuran']; ?>', <?php echo $product['harga']; ?>, <?php echo $product['stok']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-action btn-delete" onclick="deleteProduct(<?php echo $product['id']; ?>, '<?php echo addslashes($product['nama']); ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis</label>
                            <select class="form-control" name="jenis" required>
                                <option value="">Pilih Jenis</option>
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Snack">Snack</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ukuran</label>
                            <input type="text" class="form-control" name="ukuran" placeholder="e.g., 250ml, 500g, Large" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" class="form-control" name="harga" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="add_product" class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div class="modal fade" id="editProductModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="product_id" id="edit_product_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" name="nama" id="edit_nama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis</label>
                            <select class="form-control" name="jenis" id="edit_jenis" required>
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Snack">Snack</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ukuran</label>
                            <input type="text" class="form-control" name="ukuran" id="edit_ukuran" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" class="form-control" name="harga" id="edit_harga" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" id="edit_stok" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update_product" class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update Stock Modal -->
    <div class="modal fade" id="stockModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title"><i class="fas fa-box me-2"></i>Update Stok</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="product_id" id="stock_product_id">
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Produk: <strong id="stock_product_name"></strong>
                            <br>
                            Stok Saat Ini: <strong id="stock_current"></strong>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok Baru</label>
                            <input type="number" class="form-control" name="stok" id="stock_new" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update_stock" class="btn btn-primary-custom">
                            <i class="fas fa-check me-2"></i>Update Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Form (Hidden) -->
    <form method="POST" id="deleteForm">
        <input type="hidden" name="product_id" id="delete_product_id">
        <input type="hidden" name="delete_product" value="1">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openStockModal(id, name, currentStock) {
            document.getElementById('stock_product_id').value = id;
            document.getElementById('stock_product_name').textContent = name;
            document.getElementById('stock_current').textContent = currentStock;
            document.getElementById('stock_new').value = currentStock;
            
            new bootstrap.Modal(document.getElementById('stockModal')).show();
        }
        
        function openEditModal(id, nama, jenis, ukuran, harga, stok) {
            document.getElementById('edit_product_id').value = id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_jenis').value = jenis;
            document.getElementById('edit_ukuran').value = ukuran;
            document.getElementById('edit_harga').value = harga;
            document.getElementById('edit_stok').value = stok;
            
            new bootstrap.Modal(document.getElementById('editProductModal')).show();
        }
        
        function deleteProduct(id, name) {
            if (confirm(`Apakah Anda yakin ingin menghapus produk "${name}"?`)) {
                document.getElementById('delete_product_id').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>