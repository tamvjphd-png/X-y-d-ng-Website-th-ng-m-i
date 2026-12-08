<div class="row g-3 mb-4">
 <div class="col-md-4">
 <div class="card shadow-sm"><div class="card-body text-center">  <div class="text-muted small">Sản phẩm chưa có ảnh nào</div>  <div class="fs-3 fw-bold text-danger"><?=
$audit['no_image_count'] ?></div>
 </div></div>
 </div>
 <div class="col-md-4">
 <div class="card shadow-sm"><div class="card-body text-center">  <div class="text-muted small">Bản ghi ảnh thiếu tệp trên  đĩa</div>
 <div class="fs-3 fw-bold text-danger"><?=
count($audit['missing_file_products']) ?></div>
 </div></div>
 </div>
 <div class="col-md-4">
 <div class="card shadow-sm"><div class="card-body text-center">  <div class="text-muted small">Tổng số ảnh trong hệ thống</div>  <div class="fs-3 fw-bold"><?= $audit['total_images'] ?></div>  </div></div>
 </div>
</div>
<div class="card shadow-sm mb-4">
 <div class="card-body">
 <h2 class="h6 mb-3">Sản phẩm đang bán có ít hơn 2 ảnh</h2>  <?php if (empty($audit['few_image_products'])): ?>  <p class="small text-muted mb-0">Không có sản phẩm nào thiếu  ảnh.</p>
 <?php else: ?>
 <table class="table table-sm">
 <thead><tr><th>Sản phẩm</th><th>Số ảnh hiện  có</th><th></th></tr></thead>
 <tbody>
 <?php foreach ($audit['few_image_products'] as $p): ?>  <tr>
 <td><?= e($p['name']) ?></td>
 <td><?= (int) $p['image_count'] ?></td>  <td><a href="<?= e(base_url('admin/product/edit/' .  $p['id'])) ?>" class="btn btn-sm btn-outline-primary">Bổ sung ảnh</a></td>  </tr>
 <?php endforeach; ?>
 </tbody>
 </table>
 <?php endif; ?>
 </div>
</div>
<div class="card shadow-sm">
 <div class="card-body">
 <h2 class="h6 mb-3">Bản ghi ảnh có trong CSDL nhưng thiếu tệp trên  đĩa</h2>
 <?php if (empty($audit['missing_file_products'])): ?>  <p class="small text-muted mb-0">Không có bản ghi ảnh nào bị thiếu tệp.</p>
 <?php else: ?>
 <table class="table table-sm">
 <thead><tr><th>Sản phẩm</th><th>Tên
tệp</th><th></th></tr></thead>
 <tbody>
 <?php foreach ($audit['missing_file_products'] as $img): ?>  <tr>
 <td><?= e($img['product_name']) ?></td>  <td><code><?= e($img['file_name']) ?></code></td>  <td><a href="<?= e(base_url('admin/product/edit/' .  $img['product_id'])) ?>" class="btn btn-sm btn-outline-primary">Sửa  ảnh</a></td>
 </tr>
 <?php endforeach; ?>
 </tbody>
 </table>
 <?php endif; ?>
 </div>
</div>
