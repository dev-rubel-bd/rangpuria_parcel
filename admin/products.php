<?php
// admin/products.php
$pageTitle = 'Products Management';
require_once 'includes/admin-header.php';

// Handle actions
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product']) || isset($_POST['edit_product'])) {
        $name        = sanitize($_POST['name']);
        $slug        = createSlug($name) . '-' . time();
        $category_id = (int)$_POST['category_id'];
        $price       = (float)$_POST['price'];
        $discount    = (float)($_POST['discount_percent'] ?? 0);
        $stock       = (int)$_POST['stock'];
        $description = sanitize($_POST['description']);
        $short_desc  = sanitize($_POST['short_description']);
        $brand       = sanitize($_POST['brand'] ?? '');
        $sku         = sanitize($_POST['sku'] ?? '');
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_active   = isset($_POST['is_active']) ? 1 : 0;

        $image = '';
        if (!empty($_FILES['image']['name'])) {
            $upload = uploadImage($_FILES['image'], 'products');
            if ($upload['success']) $image = $upload['filename'];
        }

        if (isset($_POST['edit_product'])) {
            $id = (int)$_POST['product_id'];
            $existing = getProductById($id);
            if (!$image) $image = $existing['image'];
            $db->prepare('UPDATE products SET category_id=:c,name=:n,slug=:sl,price=:p,discount_percent=:d,stock=:st,description=:desc,short_description=:sd,brand=:b,sku=:sk,image=:img,is_featured=:f,is_active=:a WHERE id=:id')
               ->execute([':c'=>$category_id,':n'=>$name,':sl'=>$slug,':p'=>$price,':d'=>$discount,':st'=>$stock,':desc'=>$description,':sd'=>$short_desc,':b'=>$brand,':sk'=>$sku,':img'=>$image,':f'=>$is_featured,':a'=>$is_active,':id'=>$id]);
            $msg = 'success|Product updated successfully.';
        } else {
            $db->prepare('INSERT INTO products (category_id,name,slug,price,discount_percent,stock,description,short_description,brand,sku,image,is_featured,is_active) VALUES (:c,:n,:sl,:p,:d,:st,:desc,:sd,:b,:sk,:img,:f,:a)')
               ->execute([':c'=>$category_id,':n'=>$name,':sl'=>$slug,':p'=>$price,':d'=>$discount,':st'=>$stock,':desc'=>$description,':sd'=>$short_desc,':b'=>$brand,':sk'=>$sku,':img'=>$image,':f'=>$is_featured,':a'=>$is_active]);
            $msg = 'success|Product added successfully.';
        }
    }
    if (isset($_POST['delete_product'])) {
        $db->prepare('DELETE FROM products WHERE id=:id')->execute([':id' => (int)$_POST['product_id']]);
        $msg = 'success|Product deleted.';
    }
}

// Fetch
$search = sanitize($_GET['q'] ?? '');
$catFilter = (int)($_GET['cat'] ?? 0);
$where = ['1=1'];
$params = [];
if ($search) { $where[] = 'p.name LIKE :q'; $params[':q'] = "%$search%"; }
if ($catFilter) { $where[] = 'p.category_id = :c'; $params[':c'] = $catFilter; }

$allCategories = getCategories();
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page-1)*$perPage;

$stmt = $db->prepare('SELECT p.*,c.name AS cat_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE '.implode(' AND ',$where).' ORDER BY p.created_at DESC LIMIT :l OFFSET :o');
foreach($params as $k=>$v) $stmt->bindValue($k,$v);
$stmt->bindValue(':l',$perPage,PDO::PARAM_INT);
$stmt->bindValue(':o',$offset,PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

$countStmt = $db->prepare('SELECT COUNT(*) FROM products p WHERE '.implode(' AND ',$where));
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

[$msgType, $msgText] = $msg ? explode('|', $msg, 2) : [null, null];
?>

<?php if($msgText): ?>
<div class="alert alert-<?= $msgType === 'success' ? 'success' : 'danger' ?> alert-auto alert-dismissible fade show">
  <?= $msgText ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Products <span class="badge bg-secondary"><?= $total ?></span></h5>
  </div>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal">
    <i class="fas fa-plus me-2"></i>Add Product
  </button>
</div>

<!-- Filters -->
<div class="card border-0 shadow-soft mb-4">
  <div class="card-body">
    <form method="GET" class="row g-2">
      <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= $search ?>">
      </div>
      <div class="col-md-4">
        <select name="cat" class="form-select">
          <option value="">All Categories</option>
          <?php foreach($allCategories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $catFilter==$c['id']?'selected':'' ?>><?= sanitize($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <button class="btn btn-primary w-100">Filter</button>
      </div>
    </form>
  </div>
</div>

<!-- Table -->
<div class="card border-0 shadow-soft">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover admin-table mb-0">
        <thead class="table-light">
          <tr><th>Image</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach($products as $p): ?>
        <tr>
          <td><img src="<?= productImage($p['image']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:8px" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.jpg'"></td>
          <td>
            <div class="fw-semibold"><?= sanitize($p['name']) ?></div>
            <small class="text-muted"><?= sanitize($p['sku']) ?></small>
          </td>
          <td><?= sanitize($p['cat_name']) ?></td>
          <td>
            <div class="fw-bold"><?= formatPrice($p['discounted_price'] ?? $p['price']) ?></div>
            <?php if($p['discount_percent'] > 0): ?><small class="text-muted text-decoration-line-through"><?= formatPrice($p['price']) ?></small><?php endif; ?>
          </td>
          <td>
            <span class="badge <?= $p['stock'] > 10 ? 'bg-success' : ($p['stock'] > 0 ? 'bg-warning text-dark' : 'bg-danger') ?>">
              <?= $p['stock'] ?>
            </span>
          </td>
          <td><?= $p['is_featured'] ? '<i class="fas fa-star text-warning"></i>' : '<i class="far fa-star text-muted"></i>' ?></td>
          <td><span class="badge <?= $p['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $p['is_active'] ? 'Active' : 'Inactive' ?></span></td>
          <td>
            <div class="d-flex gap-1">
              <button class="btn btn-sm btn-outline-primary edit-product-btn"
                data-id="<?= $p['id'] ?>"
                data-name="<?= htmlspecialchars($p['name'],ENT_QUOTES) ?>"
                data-cat="<?= $p['category_id'] ?>"
                data-price="<?= $p['price'] ?>"
                data-discount="<?= $p['discount_percent'] ?>"
                data-stock="<?= $p['stock'] ?>"
                data-brand="<?= htmlspecialchars($p['brand']??'',ENT_QUOTES) ?>"
                data-sku="<?= htmlspecialchars($p['sku']??'',ENT_QUOTES) ?>"
                data-featured="<?= $p['is_featured'] ?>"
                data-active="<?= $p['is_active'] ?>"
                data-desc="<?= htmlspecialchars($p['description']??'',ENT_QUOTES) ?>"
                data-sdesc="<?= htmlspecialchars($p['short_description']??'',ENT_QUOTES) ?>"
                data-bs-toggle="modal" data-bs-target="#productModal">
                <i class="fas fa-edit"></i>
              </button>
              <form method="POST" style="display:inline">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                <button type="submit" name="delete_product" class="btn btn-sm btn-outline-danger btn-delete">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(!$products): ?>
        <tr><td colspan="8" class="text-center py-4 text-muted">No products found</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= paginate($total, $perPage, $page, 'products.php?q='.urlencode($search).'&cat='.$catFilter) ?>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="modalTitle">Add New Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="product_id" id="productId">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label fw-semibold">Product Name *</label>
              <input type="text" name="name" id="prodName" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Category *</label>
              <select name="category_id" id="prodCat" class="form-select" required>
                <option value="">Choose...</option>
                <?php foreach($allCategories as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= sanitize($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Price (৳) *</label>
              <input type="number" name="price" id="prodPrice" class="form-control" step="0.01" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Discount (%)</label>
              <input type="number" name="discount_percent" id="prodDiscount" class="form-control" step="0.01" min="0" max="100" value="0">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Stock *</label>
              <input type="number" name="stock" id="prodStock" class="form-control" required min="0">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Brand</label>
              <input type="text" name="brand" id="prodBrand" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">SKU</label>
              <input type="text" name="sku" id="prodSku" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Short Description</label>
              <input type="text" name="short_description" id="prodSdesc" class="form-control" placeholder="Brief product summary">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Full Description</label>
              <textarea name="description" id="prodDesc" class="form-control" rows="4"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Product Image</label>
              <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_featured" id="prodFeatured">
                <label class="form-check-label fw-semibold" for="prodFeatured">Featured Product</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="prodActive" checked>
                <label class="form-check-label fw-semibold" for="prodActive">Active (Visible)</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="add_product" id="submitBtn" class="btn btn-primary">Add Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.edit-product-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.getElementById('modalTitle').textContent = 'Edit Product';
    document.getElementById('submitBtn').name = 'edit_product';
    document.getElementById('submitBtn').textContent = 'Update Product';
    document.getElementById('productId').value = this.dataset.id;
    document.getElementById('prodName').value = this.dataset.name;
    document.getElementById('prodCat').value = this.dataset.cat;
    document.getElementById('prodPrice').value = this.dataset.price;
    document.getElementById('prodDiscount').value = this.dataset.discount;
    document.getElementById('prodStock').value = this.dataset.stock;
    document.getElementById('prodBrand').value = this.dataset.brand;
    document.getElementById('prodSku').value = this.dataset.sku;
    document.getElementById('prodDesc').value = this.dataset.desc;
    document.getElementById('prodSdesc').value = this.dataset.sdesc;
    document.getElementById('prodFeatured').checked = this.dataset.featured == 1;
    document.getElementById('prodActive').checked = this.dataset.active == 1;
  });
});
document.getElementById('productModal').addEventListener('hidden.bs.modal', () => {
  document.getElementById('modalTitle').textContent = 'Add New Product';
  document.getElementById('submitBtn').name = 'add_product';
  document.getElementById('submitBtn').textContent = 'Add Product';
  document.getElementById('productId').value = '';
  document.querySelector('form').reset();
});
</script>

<?php require_once 'includes/admin-footer.php'; ?>
