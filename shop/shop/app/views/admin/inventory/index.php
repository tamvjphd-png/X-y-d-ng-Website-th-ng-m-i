<div class="d-flex justify-content-between align-items-center mb-3">  <div class="btn-group btn-group-sm">
 <a href="<?= e(base_url('admin/inventory')) ?>"
 class="btn btn-outline-secondary <?= !$lowStockOnly ? 'active' :  '' ?>">Tất cả</a>
 <a href="<?= e(base_url('admin/inventory?low_stock=1')) ?>"  class="btn btn-outline-danger <?= $lowStockOnly ? 'active' : ''  ?>">Sắp hết hàng (dưới <?= $threshold ?>)</a>
 </div>
</div>
<div class="table-responsive">
 <table class="table table-bordered bg-white align-middle">  <thead class="table-light">
 <tr>
 <th></th><th>Sản phẩm</th><th>SKU</th><th>Tồn kho hiện  tại</th><th style="width: 260px;">Nhập thêm hàng</th>
 </tr>
 </thead>
 <tbody>
 <?php foreach ($products as $p): ?>
 <tr class="<?= (int) $p['stock'] < $threshold ? 'table-danger'  : '' ?>">
 <td>
 <img src="<?= e(product_image_url($p['image'],  'thumb')) ?>" alt="<?= e($p['name']) ?>"
 style="width: 48px; height: 48px; object-fit:  cover;" class="rounded border">
 </td>
 <td><?= e($p['name']) ?></td>
 <td><?= e($p['sku']) ?></td>
 <td>
 <span class="fw-bold"><?= (int) $p['stock'] ?></span> <?php if ((int) $p['stock'] < $threshold): ?>
 <span class="badge bg-danger ms-1">Sắp hết</span>  <?php endif; ?>
 </td>
 <td>
 <form method="POST" action="<?=
e(base_url('admin/inventory/update')) ?>" class="d-flex gap-1">  <?= csrf_field() ?>
<input type="hidden" name="id" value="<?= (int)
$p['id'] ?>">
 <input type="number" name="add_quantity" min="1"  class="form-control form-control-sm" placeholder="Số lượng nhập"  style="width: 140px;">
 <button type="submit" class="btn btn-sm btn outline-primary">Nhập thêm</button>
 </form>
 </td>
 </tr>
 <?php endforeach; ?>
 </tbody>
 </table>
</div>
