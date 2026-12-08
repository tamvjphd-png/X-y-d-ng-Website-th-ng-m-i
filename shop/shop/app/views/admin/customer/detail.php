<div class="card shadow-sm mb-4">
 <div class="card-body">
 <h2 class="h6 mb-2"><?= e($customer['full_name']) ?></h2>  <p class="small mb-1">Email: <?= e($customer['email']) ?></p>  <p class="small mb-1">Điện thoại: <?= e($customer['phone'] ?: 'Chưa  cập nhật') ?></p>
 <p class="small mb-0">Địa chỉ: <?= e($customer['address'] ?: 'Chưa  cập nhật') ?></p>
 </div>
</div>
<h2 class="h6 mb-3">Lịch sử mua hàng (<?= count($orders) ?> đơn)</h2>
<?php if (empty($orders)): ?>
 <p class="text-muted">Khách hàng chưa có đơn hàng nào.</p> <?php else: ?>
 <div class="table-responsive">
 <table class="table bg-white align-middle">
 <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Tổng  tiền</th><th>Trạng thái</th><th></th></tr></thead>
 <tbody>
 <?php foreach ($orders as $o): ?>
 <tr>
 <td><?= e($o['code']) ?></td>
 <td><?= e(date('d/m/Y H:i',
strtotime($o['created_at']))) ?></td>
 <td class="text-danger fw-bold"><?= format_vnd($o['total']) ?></td>
 <td><?= order_status_badge($o['status']) ?></td>  <td><a href="<?= e(base_url('admin/order/detail/' .  $o['id'])) ?>" class="btn btn-sm btn-outline-primary">Xem</a></td>  </tr>
 <?php endforeach; ?>
 </tbody>
 </table>
 </div>
<?php endif; ?>
