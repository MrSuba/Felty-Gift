
<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_signin.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_signin.php');
    exit;
}

// Create uploads directory if it doesn't exist
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    if (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'add_product':
                    $name = $_POST['name'];
                    $description = $_POST['description'];
                    $category = $_POST['category'];
                    
                    // Handle file upload
                    $image_url = '';
                    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
                        $uploadDir = 'uploads/';
                        $fileName = uniqid() . '_' . basename($_FILES['product_image']['name']);
                        $uploadFile = $uploadDir . $fileName;
                        
                        // Check if image file is actual image
                        $check = getimagesize($_FILES['product_image']['tmp_name']);
                        if ($check !== false) {
                            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadFile)) {
                                $image_url = $uploadFile;
                            } else {
                                echo json_encode(['success' => false, 'message' => 'Failed to upload image.']);
                                exit;
                            }
                        } else {
                            echo json_encode(['success' => false, 'message' => 'File is not an image.']);
                            exit;
                        }
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Please select an image.']);
                        exit;
                    }
                    
                    $stmt = $pdo->prepare("INSERT INTO products (name, description, category, image_url) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$name, $description, $category, $image_url]);
                    
                    echo json_encode(['success' => true, 'message' => 'Product added successfully! 💕']);
                    exit;
                    
                case 'update_product':
                    $id = $_POST['id'];
                    $name = $_POST['name'];
                    $description = $_POST['description'];
                    $category = $_POST['category'];
                    
                    // Handle file upload for update
                    $image_url = $_POST['current_image'];
                    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
                        $uploadDir = 'uploads/';
                        $fileName = uniqid() . '_' . basename($_FILES['product_image']['name']);
                        $uploadFile = $uploadDir . $fileName;
                        
                        // Check if image file is actual image
                        $check = getimagesize($_FILES['product_image']['tmp_name']);
                        if ($check !== false) {
                            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadFile)) {
                                // Delete old image if it exists
                                if (!empty($_POST['current_image']) && file_exists($_POST['current_image'])) {
                                    unlink($_POST['current_image']);
                                }
                                $image_url = $uploadFile;
                            } else {
                                echo json_encode(['success' => false, 'message' => 'Failed to upload image.']);
                                exit;
                            }
                        } else {
                            echo json_encode(['success' => false, 'message' => 'File is not an image.']);
                            exit;
                        }
                    }
                    
                    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, category=?, image_url=? WHERE id=?");
                    $stmt->execute([$name, $description, $category, $image_url, $id]);
                    
                    echo json_encode(['success' => true, 'message' => 'Product updated successfully! 💕']);
                    exit;
                    
                case 'delete_product':
                    $id = $_POST['id'];
                    
                    // Get image path before deleting
                    $stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
                    $stmt->execute([$id]);
                    $product = $stmt->fetch();
                    
                    // Delete product from database
                    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
                    $stmt->execute([$id]);
                    
                    // Delete image file
                    if ($product && !empty($product['image_url']) && file_exists($product['image_url'])) {
                        unlink($product['image_url']);
                    }
                    
                    echo json_encode(['success' => true, 'message' => 'Product deleted successfully!']);
                    exit;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
            exit;
        }
    }
}

// Load products for display
$products = [];
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error loading products: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FeltyGift - Admin Panel</title>
    <link rel="icon" href="logo.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Quicksand:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --rose-pink: #ff99bb; --light-rose: #ffc9e0; --pale-pink: #fff0f7; --white: #ffffff; --text-dark: #1A2A4F; }
        body { font-family: 'Quicksand', sans-serif; color: var(--text-dark); background: linear-gradient(135deg, #ffd6e8 0%, #ffc1dc 30%, #f8a1c4 60%, #fff0f5 80%); min-height: 100vh; }
        .container { max-width: 1400px; margin: 0 auto; padding: 2rem; }
        .header { background: linear-gradient(135deg, var(--rose-pink), var(--light-rose)); padding: 2rem; border-radius: 20px; margin-bottom: 2rem; box-shadow: 0 10px 30px rgba(255, 107, 157, 0.3); display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Dancing Script', cursive; font-size: 2.5rem; color: var(--white); font-weight: 700; }
        .admin-info { display: flex; align-items: center; gap: 1rem; color: var(--white); }
        .admin-actions { display: flex; gap: 1rem; }
        .btn { padding: 0.8rem 1.5rem; border: none; border-radius: 10px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; font-family: 'Quicksand', sans-serif; text-decoration: none; display: inline-block; text-align: center; }
        .btn-primary { background: var(--white); color: var(--rose-pink); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2); }
        .btn-logout { background: rgba(255, 255, 255, 0.2); color: var(--white); border: 2px solid var(--white); }
        .btn-logout:hover { background: var(--white); color: var(--rose-pink); }
        .admin-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; }
        .card { background: var(--white); border-radius: 20px; padding: 2rem; box-shadow: 0 5px 20px rgba(255, 107, 157, 0.15); }
        .card-title { font-family: 'Dancing Script', cursive; font-size: 2rem; color: var(--rose-pink); margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-dark); }
        input, textarea, select { width: 100%; padding: 0.8rem; border: 2px solid var(--light-rose); border-radius: 10px; font-family: 'Quicksand', sans-serif; font-size: 1rem; transition: all 0.3s ease; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: var(--rose-pink); box-shadow: 0 0 10px rgba(255, 107, 157, 0.2); }
        textarea { min-height: 100px; resize: vertical; }
        .btn-form { padding: 0.8rem 2rem; border: none; border-radius: 10px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; font-family: 'Quicksand', sans-serif; }
        .btn-form-primary { background: var(--rose-pink); color: var(--white); width: 100%; }
        .btn-form-primary:hover { background: var(--light-rose); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3); }
        .btn-form-secondary { background: #6c757d; color: var(--white); }
        .btn-form-secondary:hover { background: #5a6268; }
        .btn-danger { background: #dc3545; color: var(--white); padding: 0.5rem 1rem; font-size: 0.9rem; }
        .btn-danger:hover { background: #c82333; }
        .btn-edit { background: #ffc107; color: var(--text-dark); padding: 0.5rem 1rem; font-size: 0.9rem; margin-right: 0.5rem; }
        .btn-edit:hover { background: #e0a800; }
        .products-list { max-height: 600px; overflow-y: auto; }
        .product-item { background: var(--pale-pink); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s ease; }
        .product-item:hover { transform: translateX(5px); box-shadow: 0 5px 15px rgba(255, 107, 157, 0.2); }
        .product-details { flex: 1; }
        .product-name { font-weight: 600; font-size: 1.2rem; color: var(--rose-pink); margin-bottom: 0.5rem; }
        .product-category { display: inline-block; background: var(--light-rose); color: var(--text-dark); padding: 0.2rem 0.8rem; border-radius: 15px; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .product-actions { display: flex; gap: 0.5rem; }
        .product-image-preview { width: 80px; height: 80px; object-fit: contain; border-radius: 10px; margin-right: 1rem; border: 2px solid var(--light-rose); background: var(--pale-pink); padding: 5px; }
        .product-info-with-image { display: flex; align-items: center; }
        .image-preview { max-width: 100%; max-height: 300px; object-fit: contain; border-radius: 10px; border: 2px solid var(--light-rose); background: var(--pale-pink); padding: 10px; display: none; }
        .image-preview.show { display: block; }
        .file-input-wrapper { position: relative; overflow: hidden; display: inline-block; width: 100%; }
        .file-input-wrapper input[type=file] { position: absolute; left: 0; top: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; }
        .file-input-label { display: block; padding: 0.8rem; background: var(--pale-pink); border: 2px dashed var(--light-rose); border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease; }
        .file-input-label:hover { border-color: var(--rose-pink); background: var(--light-rose); }
        .file-name { margin-top: 0.5rem; font-size: 0.9rem; color: #666; }
        .empty-state { text-align: center; padding: 3rem; color: var(--text-dark); }
        .empty-state-icon { font-size: 4rem; margin-bottom: 1rem; }
        @media (max-width: 968px) { 
            .admin-grid { grid-template-columns: 1fr; }
            .product-item { flex-direction: column; align-items: flex-start; }
            .product-actions { margin-top: 1rem; width: 100%; justify-content: flex-end; }
            .header { flex-direction: column; gap: 1rem; text-align: center; }
            .admin-info { flex-direction: column; }
        }
        /* Updated button styles for edit and delete */
/* Beautiful Edit and Delete Buttons */
.btn-edit {
    background: linear-gradient(135deg, #ffd93d, #ffcd38);
    color: var(--text-dark);
    padding: 0.6rem 1.2rem;
    font-size: 0.9rem;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(255, 217, 61, 0.3);
    display: flex;
    align-items: center;
    gap: 0.3rem;
    margin-right: 0.5rem;
}

.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(255, 217, 61, 0.4);
    background: linear-gradient(135deg, #ffdf5a, #ffd33d);
}

.btn-edit:active {
    transform: translateY(0);
}

.btn-danger {
    background: linear-gradient(135deg, #ff6b6b, #ff5252);
    color: var(--white);
    padding: 0.6rem 1.2rem;
    font-size: 0.9rem;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(255, 107, 107, 0.4);
    background: linear-gradient(135deg, #ff7b7b, #ff6b6b);
}

.btn-danger:active {
    transform: translateY(0);
}

.product-actions {
    display: flex;
    gap: 0.5rem;
    flex-shrink: 0;
}

.product-item {
    background: var(--pale-pink);
    padding: 1.5rem;
    border-radius: 15px;
    margin-bottom: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.product-item:hover {
    transform: translateX(5px);
    box-shadow: 0 8px 25px rgba(255, 107, 157, 0.25);
    border-color: var(--light-rose);
}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">FeltyGift Admin</div>
            <div class="admin-info">
                <div>Welcome, <?php echo htmlspecialchars($_SESSION['admin_full_name']); ?>! 👋</div>
                <div class="admin-actions">
                    <a href="index1.php" class="btn btn-primary">View Site</a>
                    <a href="?logout=true" class="btn btn-logout">Logout</a>
                </div>
            </div>
        </div>

        <div class="admin-grid">
            <!-- Product Form -->
            <div class="card">
                <h2 class="card-title" id="formTitle">Add New Product</h2>
                <form id="productForm" enctype="multipart/form-data">
                    <input type="hidden" id="productId" name="id">
                    <input type="hidden" name="action" id="formAction" value="add_product">
                    <input type="hidden" id="currentImage" name="current_image">
                    
                    <div class="form-group">
                        <label for="productName">Product Name</label>
                        <input type="text" id="productName" name="name" required placeholder="e.g., Handmade Candle">
                    </div>

                    <div class="form-group">
                        <label for="productDescription">Description</label>
                        <textarea id="productDescription" name="description" required placeholder="Describe your product..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="productImage">Product Image</label>
                        <div class="file-input-wrapper">
                            <div class="file-input-label" id="fileInputLabel">
                                📷 Click to upload image
                            </div>
                            <input type="file" id="productImage" name="product_image" accept="image/*" required>
                        </div>
                        <div class="file-name" id="fileName"></div>
                        <img id="imagePreview" class="image-preview" alt="Image Preview">
                    </div>

                    <div class="form-group">
                        <label for="productCategory">Category</label>
                        <select id="productCategory" name="category" required>
                            <option value="">Select Category</option>
                            <option value="plush">Candles</option>
                            <option value="gifts">Doll</option>
                            <option value="custom">Custom</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-form btn-form-primary" id="submitBtn">Add Product</button>
                    <button type="button" class="btn-form btn-form-secondary" id="cancelBtn" style="display:none; margin-top:0.5rem;" onclick="resetForm()">Cancel</button>
                </form>
            </div>

            <!-- Products List -->
            <div class="card">
                <h2 class="card-title">Products Management</h2>
                <div id="productsList" class="products-list">
                    <?php if (empty($products)): ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">📦</div>
                            <h3>No Products Yet</h3>
                            <p>Start by adding your first product!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="product-item">
                                <div class="product-info-with-image">
                                    <?php if (!empty($product['image_url'])): ?>
                                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image-preview" onerror="this.style.display='none'">
                                    <?php endif; ?>
                                    <div class="product-details">
                                        <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                        <span class="product-category"><?php echo getCategoryName($product['category']); ?></span>
                                        <p style="color: var(--text-dark); margin-top: 0.5rem;"><?php echo htmlspecialchars($product['description']); ?></p>
                                    </div>
                                </div>
                               <div class="product-actions">
    <button class="btn-edit" onclick="editProduct(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo addslashes($product['description']); ?>', '<?php echo $product['category']; ?>', '<?php echo addslashes($product['image_url']); ?>')">
        <span style="font-size: 1.1em;">✏️</span> Edit
    </button>
    <button class="btn-danger" onclick="deleteProduct(<?php echo $product['id']; ?>)">
        <span style="font-size: 1.1em;">🗑️</span> Delete
    </button>
</div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function getCategoryName(category) {
            const names = {
                'plush': 'Candles',
                'gifts': 'Doll',
                'custom': 'Custom'
            };
            return names[category] || category;
        }

        // Setup event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // File input handling
            const fileInput = document.getElementById('productImage');
            const fileInputLabel = document.getElementById('fileInputLabel');
            const fileName = document.getElementById('fileName');
            const imagePreview = document.getElementById('imagePreview');

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    fileName.textContent = 'Selected: ' + file.name;
                    fileInputLabel.textContent = '📷 Change image';
                    
                    // Show preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.classList.add('show');
                    }
                    reader.readAsDataURL(file);
                } else {
                    fileName.textContent = '';
                    fileInputLabel.textContent = '📷 Click to upload image';
                    imagePreview.classList.remove('show');
                }
            });

            // Form submission
            document.getElementById('productForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                try {
                    const response = await fetch('admin.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    if (result.success) {
                        alert(result.message);
                        window.location.reload();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Error saving product. Please try again.');
                }
            });
        });

        // Edit product
        function editProduct(id, name, description, category, image_url) {
            document.getElementById('productId').value = id;
            document.getElementById('productName').value = name;
            document.getElementById('productDescription').value = description;
            document.getElementById('productCategory').value = category;
            document.getElementById('currentImage').value = image_url;
            document.getElementById('formAction').value = 'update_product';

            // Remove required attribute for update
            document.getElementById('productImage').removeAttribute('required');

            // Show current image preview
            const imagePreview = document.getElementById('imagePreview');
            const fileName = document.getElementById('fileName');
            const fileInputLabel = document.getElementById('fileInputLabel');
            
            if (image_url) {
                imagePreview.src = image_url;
                imagePreview.classList.add('show');
                fileName.textContent = 'Current image will be kept unless you upload a new one';
                fileInputLabel.textContent = '📷 Upload new image (optional)';
            }

            document.getElementById('formTitle').textContent = 'Edit Product';
            document.getElementById('submitBtn').textContent = 'Update Product';
            document.getElementById('cancelBtn').style.display = 'block';

            // Scroll to form
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Delete product
        async function deleteProduct(id) {
            if (!confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                return;
            }

            const formData = new FormData();
            formData.append('action', 'delete_product');
            formData.append('id', id);

            try {
                const response = await fetch('admin.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                if (result.success) {
                    alert(result.message);
                    window.location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error deleting product. Please try again.');
            }
        }

        // Reset form
        function resetForm() {
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('currentImage').value = '';
            document.getElementById('formAction').value = 'add_product';
            document.getElementById('imagePreview').classList.remove('show');
            document.getElementById('fileName').textContent = '';
            document.getElementById('fileInputLabel').textContent = '📷 Click to upload image';
            document.getElementById('productImage').setAttribute('required', 'required');
            document.getElementById('formTitle').textContent = 'Add New Product';
            document.getElementById('submitBtn').textContent = 'Add Product';
            document.getElementById('cancelBtn').style.display = 'none';
        }
    </script>
</body>
</html>

<?php
function getCategoryName($category) {
    $names = [
        'plush' => 'Candles',
        'gifts' => 'Doll',
        'custom' => 'Custom'
    ];
    return $names[$category] ?? $category;
}
?>
