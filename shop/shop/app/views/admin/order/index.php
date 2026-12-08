<form method="GET" class="row g-2 mb-3">
 <div class="col-md-3">
 <select name="status" class="form-select form-select-sm">  <option value="">-- Tất cả trạng thái --</option>  <?php foreach ($statuses as $s): ?>
 <option value="<?= e($s) ?>" <?= $filters['status'] === $s  ? 'selected' : '' ?>>
 <?= e($s) ?>
 </option>
 <?php endforeach; ?>
 </select>
 </div>
 <div class="col-md-3">
 <input type="text" name="code" class="form-control form-control-sm"  placeholder="Mã đơn hàng"
 value="<?= e($filters['code']) ?>">
 </div>
 <div class="col-md-2">
 <input type="date" name="date_from" class="form-control form control-sm" value="<?= e($filters['date_from']) ?>">
 </div>
 <div class="col-md-2">
 <input type="date" name="date_to" class="form-control form-control sm" value="<?= e($filters['date_to']) ?>">
 </div>
 <div class="col-md-2">
 <button type="submit" class="btn btn-sm btn-outline-primary w 100">Lọc</button>
 </div>
</form>
<div class="table-responsive">
 <table class="table table-bordered bg-white align-middle">  <thead class="table-light">
 <tr>
 <th>Mã đơn</th>
 <th>Khách nhận</th>
 <th>Ngày đặt</th>
 <th>Tổng tiền</th>
 <th>Trạng thái</th>
 <th>Thanh toán</th>
 <th></th>
 </tr>
 </thead>
 <tbody>
 <?php foreach ($result['items'] as $order): ?>
 <tr>
 <td><?= e($order['code']) ?></td>
 <td><?= e($order['receiver_name']) ?></td>  <td><?= e(date('d/m/Y H:i',
strtotime($order['created_at']))) ?></td>
 <td class="text-danger fw-bold"><?=
format_vnd($order['total']) ?></td>
 <td><?= order_status_badge($order['status']) ?></td>  <td><?= e($order['payment_status']) ?></td>  <td>
 <a href="<?= e(base_url('admin/order/detail/' .  $order['id'])) ?>" class="btn btn-sm btn-outline-primary">Xem</a>  </td>
 </tr>
 <?php endforeach; ?>
 <?php if (empty($result['items'])): ?>
 <tr><td colspan="7" class="text-center text-muted py-4">Không  có đơn hàng nào phù hợp.</td></tr>
 <?php endif; ?>
 </tbody>
 </table>
</div>
<?= pagination_html($result['page'], $result['totalPages'],  'admin/order/index') ?>
