<div class="row g-3 mb-4">
 <div class="col-md-4">
 <div class="card shadow-sm"><div class="card-body text-center">  <div class="text-muted small">Doanh thu 14 ngày qua (đơn đã  giao)</div>
 <div class="fs-4 fw-bold text-danger"><?=
format_vnd(array_sum(array_column($revenueByDay, 'revenue'))) ?></div>  </div></div>
 </div>
 <div class="col-md-4">
 <div class="card shadow-sm"><div class="card-body text-center">  <div class="text-muted small">Sản phẩm bán chạy có dữ liệu</div>
 <div class="fs-4 fw-bold"><?= count($topProducts) ?></div>  </div></div>
 </div>
 <div class="col-md-4">
 <div class="card shadow-sm"><div class="card-body text-center">  <div class="text-muted small">Sản phẩm sắp hết hàng</div>  <div class="fs-4 fw-bold text-danger"><?= count($lowStock)  ?></div>
 </div></div>
 </div>
</div>
<div class="row g-4">
 <div class="col-lg-7">
 <div class="card shadow-sm mb-4">
 <div class="card-body">
 <h2 class="h6 mb-3">Doanh thu theo ngày (14 ngày gần nhất, chỉ tính đơn đã giao)</h2>
 <canvas id="revenueChart" height="110"></canvas>  </div>
 </div>
 <div class="card shadow-sm">
 <div class="card-body">
 <h2 class="h6 mb-3">Số đơn theo trạng thái</h2>  <canvas id="statusChart" height="110"></canvas>  </div>
 </div>
 </div>
 <div class="col-lg-5">
 <div class="card shadow-sm mb-4">
 <div class="card-body">
 <h2 class="h6 mb-3">Top 5 sản phẩm bán chạy</h2>  <?php foreach ($topProducts as $p): ?>
 <div class="d-flex align-items-center gap-2 mb-2">  <img src="<?= e(product_image_url($p['image'],  'thumb')) ?>" alt="<?= e($p['name']) ?>"
 style="width: 40px; height: 40px; object-fit:  cover;" class="rounded border">
 <div class="flex-grow-1 small"><?= e($p['name'])  ?></div>
 <div class="small text-muted"><?= (int)  $p['sold_count'] ?> đã bán</div>
 </div>
 <?php endforeach; ?>
 <?php if (empty($topProducts)): ?>
 <p class="small text-muted mb-0">Chưa có dữ liệu bán  hàng.</p>
 <?php endif; ?>
 </div>
 </div>
 <div class="card shadow-sm">
 <div class="card-body">
 <h2 class="h6 mb-3">Sắp hết hàng</h2>
 <?php foreach ($lowStock as $p): ?>
 <div class="d-flex align-items-center gap-2 mb-2">  <img src="<?= e(product_image_url($p['image'],  'thumb')) ?>" alt="<?= e($p['name']) ?>"
 style="width: 40px; height: 40px; object-fit:  cover;" class="rounded border">
 <div class="flex-grow-1 small"><?= e($p['name'])  ?></div>
 <div class="small text-danger"><?= (int)  $p['stock'] ?> còn lại</div>
 </div>
 <?php endforeach; ?>
 <?php if (empty($lowStock)): ?>
 <p class="small text-muted mb-0">Không có sản phẩm nào  sắp hết hàng.</p>
 <?php endif; ?>
 </div>
 </div>
 </div>
</div>
<script
src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></s cript>
<script>
var revenueLabels = <?= json_encode(array_column($revenueByDay, 'day')) ?>; var revenueData = <?= json_encode(array_map('floatval',
array_column($revenueByDay, 'revenue'))) ?>;
new Chart(document.getElementById('revenueChart'), {
 type: 'line',
 data: {
 labels: revenueLabels,
 datasets: [{ label: 'Doanh thu (đ)', data: revenueData, borderColor: '#0d6efd', tension: 0.2 }]
 },
 options: { plugins: { legend: { display: false } } }
});
var statusLabels = <?= json_encode(array_column($ordersByStatus, 'status'))  ?>;
var statusData = <?= json_encode(array_map('intval',
array_column($ordersByStatus, 'total'))) ?>;
new Chart(document.getElementById('statusChart'), {
 type: 'bar',
 data: {
 labels: statusLabels,
 datasets: [{ label: 'Số đơn', data: statusData, backgroundColor: '#198754' }]
 },
 options: { plugins: { legend: { display: false } } }
});
</script>
