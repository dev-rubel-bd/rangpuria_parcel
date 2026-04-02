<?php
// admin/categories.php
$pageTitle = 'Categories Management';
require_once 'includes/admin-header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_category'])) {
        $name     = sanitize($_POST['name']);
        $slug     = createSlug($name);
        $icon     = sanitize($_POST['icon'] ?? 'fa-tag');
        $is_active= isset($_POST['is_active']) ? 1 : 0;
        $sort     = (int)($_POST['sort_order'] ?? 0);

        if (isset($_POST['cat_id']) && $_POST['cat_id']) {
            $db->prepare('UPDATE categories SET name=:n,slug=:s,icon=:i,is_active=:a,sort_order=:so WHERE id=:id')
               ->execute([':n'=>$name,':s'=>$slug,':i'=>$icon,':a'=>$is_active,':so'=>$sort,':id'=>(int)$_POST['cat_id']]);
            $msg = 'success|Category updated.';
        } else {
            $db->prepare('INSERT INTO categories (name,slug,icon,is_active,sort_order) VALUES (:n,:s,:i,:a,:so)')
               ->execute([':n'=>$name,':s'=>$slug,':i'=>$icon,':a'=>$is_active,':so'=>$sort]);
            $msg = 'success|Category added.';
        }
    }
    if (isset($_POST['delete_cat'])) {
        $db->prepare('DELETE FROM categories WHERE id=:id')->execute([':id'=>(int)$_POST['cat_id']]);
        $msg = 'success|Category deleted.';
    }
}

$cats = $db->query('SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id ORDER BY c.sort_order')->fetchAll();
[$msgType, $msgText] = $msg ? explode('|', $msg, 2) : [null, null];

$faIcons = ['fa-tag','fa-male','fa-female','fa-child','fa-microchip','fa-home','fa-heartbeat','fa-football-ball','fa-book','fa-tshirt','fa-laptop','fa-mobile-alt','fa-camera','fa-gamepad','fa-utensils'];
?>

<?php if($msgText): ?>
<div class="alert alert-<?= $msgType==='success'?'success':'danger' ?> alert-auto alert-dismissible fade show">
  <?= $msgText ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Categories <span class="badge bg-secondary"><?= count($cats) ?></span></h5>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#catModal">
    <i class="fas fa-plus me-2"></i>Add Category
  </button>
</div>

<div class="card border-0 shadow-soft">
  <div class="card-body p-0">
    <table class="table table-hover admin-table mb-0">
      <thead class="table-light">
        <tr><th>Icon</th><th>Name</th><th>Slug</th><th>Products</th><th>Order</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php foreach($cats as $c): ?>
      <tr>
        <td><div class="cat-icon" style="width:36px;height:36px;font-size:.9rem"><i class="fas <?= $c['icon'] ?>"></i></div></td>
        <td><strong><?= sanitize($c['name']) ?></strong></td>
        <td><code><?= sanitize($c['slug']) ?></code></td>
        <td><span class="badge bg-info"><?= $c['product_count'] ?></span></td>
        <td><?= $c['sort_order'] ?></td>
        <td><span class="badge <?= $c['is_active']?'bg-success':'bg-secondary' ?>"><?= $c['is_active']?'Active':'Inactive' ?></span></td>
        <td>
          <div class="d-flex gap-1">
            <button class="btn btn-sm btn-outline-primary edit-cat-btn"
              data-id="<?= $c['id'] ?>" data-name="<?= htmlspecialchars($c['name'],ENT_QUOTES) ?>"
              data-icon="<?= $c['icon'] ?>" data-active="<?= $c['is_active'] ?>"
              data-sort="<?= $c['sort_order'] ?>"
              data-bs-toggle="modal" data-bs-target="#catModal">
              <i class="fas fa-edit"></i>
            </button>
            <form method="POST" style="display:inline">
              <input type="hidden" name="cat_id" value="<?= $c['id'] ?>">
              <button type="submit" name="delete_cat" class="btn btn-sm btn-outline-danger btn-delete">
                <i class="fas fa-trash"></i>
              </button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Category Modal -->
<div class="modal fade" id="catModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="catModalTitle">Add Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="cat_id" id="catId">
          <div class="mb-3">
            <label class="form-label fw-semibold">Category Name *</label>
            <input type="text" name="name" id="catName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Font Awesome Icon</label>
            <select name="icon" id="catIcon" class="form-select">
              <?php foreach($faIcons as $ic): ?>
                <option value="<?= $ic ?>"><?= $ic ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Sort Order</label>
            <input type="number" name="sort_order" id="catSort" class="form-control" value="0">
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="catActive" checked>
            <label class="form-check-label" for="catActive">Active</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="save_category" class="btn btn-primary" id="catSubmitBtn">Add Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.edit-cat-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.getElementById('catModalTitle').textContent = 'Edit Category';
    document.getElementById('catSubmitBtn').textContent = 'Update Category';
    document.getElementById('catId').value = this.dataset.id;
    document.getElementById('catName').value = this.dataset.name;
    document.getElementById('catIcon').value = this.dataset.icon;
    document.getElementById('catSort').value = this.dataset.sort;
    document.getElementById('catActive').checked = this.dataset.active == 1;
  });
});
document.getElementById('catModal').addEventListener('hidden.bs.modal', () => {
  document.getElementById('catModalTitle').textContent = 'Add Category';
  document.getElementById('catSubmitBtn').textContent = 'Add Category';
  document.getElementById('catId').value = '';
  document.querySelector('form').reset();
});
</script>

<?php require_once 'includes/admin-footer.php'; ?>
