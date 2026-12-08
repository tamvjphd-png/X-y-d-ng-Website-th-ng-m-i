<div class="d-flex justify-content-between align-items-center mb-3">  <h1 class="h4 mb-0">Đơn hàng <?= e($order['code']) ?></h1>  <?= order_status_badge($order['status']) ?>
</div>
<div class="row g-4">
 <div class="col-lg-7">
 <div class="card shadow-sm mb-3">
 <div class="card-body">
 <h2 class="h6 mb-3">Sản phẩm (đóng gói theo danh sách  này)</h2>
 <?php foreach ($order['items'] as $item): ?>  <div class="d-flex align-items-center gap-2 mb-2">  <img src="<?= e(product_image_url($item['image'],  'thumb')) ?>" alt="<?= e($item['product_name']) ?>"
 style="width: 48px; height: 48px; object-fit:  cover;" class="rounded border">
 <div class="flex-grow-1 small">
 <?= e($item['product_name']) ?> &times; <?=  (int) $item['quantity'] ?>
 </div>
<div class="small text-nowrap"><?=
format_vnd($item['line_total']) ?></div>
 </div>
 <?php endforeach; ?>
 <hr>
 <div class="d-flex justify-content-between fw-bold">  <span>Tổng cộng</span><span class="text-danger"><?=  format_vnd($order['total']) ?></span>
 </div>
 </div>
 </div>
 <div class="card shadow-sm mb-3">
 <div class="card-body">
 <h2 class="h6 mb-3">Lịch sử trạng thái</h2>  <?php if (empty($logs)): ?>
 <p class="small text-muted mb-0">Chưa có thay đổi trạng  thái nào (đơn vẫn đang chờ xác nhận).</p>
 <?php else: ?>
 <table class="table table-sm mb-0">
 <thead><tr><th>Thời
gian</th><th>Từ</th><th>Đến</th><th>Người đổi</th><th>Ghi  chú</th></tr></thead>
 <tbody>
<?php foreach ($logs as $log): ?>
 <tr>
 <td class="small"><?= e(date('d/m/Y H:i',  strtotime($log['created_at']))) ?></td>
 <td class="small"><?= e($log['old_status'])  ?></td>
 <td class="small"><?= e($log['new_status'])  ?></td>
 <td class="small"><?=
e($log['changed_by_name'] ?? 'Hệ thống') ?></td>
 <td class="small"><?= e($log['note'] ?? '')  ?></td>
 </tr>
 <?php endforeach; ?>
</tbody>
 </table>
 <?php endif; ?>
 </div>
 </div>
 <div class="card shadow-sm">
 <div class="card-body">
 <h2 class="h6 mb-3">Lịch sử thanh toán</h2>  <?php if (empty($payments)): ?>
 <p class="small text-muted mb-0">Chưa có giao dịch  thanh toán nào được ghi nhận.</p>
 <?php else: ?>
 <table class="table table-sm mb-0">
 <thead><tr><th>Thời gian</th><th>Phương  thức</th><th>Số tiền</th><th>Mã giao dịch</th><th>Kết quả</th></tr></thead>  <tbody>
<?php foreach ($payments as $p): ?>
 <tr>
 <td class="small"><?= e(date('d/m/Y H:i',  strtotime($p['paid_at']))) ?></td>
 <td class="small"><?= e($p['method'])  ?></td>
 <td class="small"><?=
format_vnd($p['amount']) ?></td>
 <td class="small"><?=
e($p['transaction_ref']) ?></td>
 <td class="small"><?= $p['status'] ===  'success' ? '<span class="text-success">Thành công</span>' : '<span  class="text-danger">Thất bại</span>' ?></td>
 </tr>
 <?php endforeach; ?>
</tbody>
 </table>
 <?php endif; ?>
 </div>
 </div>
 </div>
 <div class="col-lg-5">
 <div class="card shadow-sm mb-3">
 <div class="card-body">
 <h2 class="h6 mb-2">Thông tin nhận hàng</h2>  <p class="small mb-1"><strong><?=
e($order['receiver_name']) ?></strong> &middot; <?= e($order['phone'])  ?></p>
 <p class="small mb-0"><?= e($order['address']) ?></p>  </div>
 </div>
 <div class="card shadow-sm mb-3">
 <div class="card-body">
 <h2 class="h6 mb-2">Chuyển trạng thái</h2>  <?php if (empty($nextStates)): ?>
 <p class="small text-muted mb-0">Đơn hàng đã ở trạng  thái cuối, không thể chuyển tiếp.</p>
 <?php else: ?>
 <form method="POST" action="<?=
e(base_url('admin/order/changeStatus')) ?>">
 <?= csrf_field() ?>
<input type="hidden" name="id" value="<?= (int)
$order['id'] ?>">
 <select name="status" class="form-select form select-sm mb-2">
 <?php foreach ($nextStates as $s): ?>  <option value="<?= e($s) ?>"><?= e($s)  ?></option>
 <?php endforeach; ?>
 </select>
<input type="text" name="note" class="form-control
form-control-sm mb-2" placeholder="Ghi chú (tuỳ chọn)">
 <button type="submit" class="btn btn-sm btn-primary  w-100">Cập nhật trạng thái</button>
 </form>
 <?php endif; ?>
 </div>
 </div>
 <div class="card shadow-sm mb-3">
 <div class="card-body">
 <h2 class="h6 mb-2">Vận chuyển</h2>
 <form method="POST" action="<?=
e(base_url('admin/order/updateShipping')) ?>">
 <?= csrf_field() ?>
<input type="hidden" name="id" value="<?= (int)
$order['id'] ?>">
 <input type="text" name="shipping_carrier" class="form control form-control-sm mb-2"
 placeholder="Đơn vị vận chuyển (vd: Giao Hàng  Nhanh)" value="<?= e($order['shipping_carrier'] ?? '') ?>">  <input type="text" name="tracking_code" class="form control form-control-sm mb-2"
 placeholder="Mã vận đơn" value="<?=  e($order['tracking_code'] ?? '') ?>">
 <button type="submit" class="btn btn-sm btn-outline secondary w-100">Lưu thông tin vận chuyển</button>
 </form>
 </div>
 </div>
 <div class="card shadow-sm">
 <div class="card-body">
 <h2 class="h6 mb-2">Thanh toán</h2>
 <p class="small mb-2">
 Phương thức: <?= e($order['payment_method']) ?><br> Trạng thái: <strong><?= e($order['payment_status'])
?></strong>
 </p>
 <?php if ($order['status'] === 'CANCELLED' &&  $order['payment_status'] === 'PAID'): ?>
 <form method="POST" action="<?=
e(base_url('admin/order/markRefunded')) ?>"
 onsubmit="return confirm('Xác nhận đã hoàn tiền  cho khách ngoài hệ thống?');">
 <?= csrf_field() ?>
<input type="hidden" name="id" value="<?= (int)
$order['id'] ?>">
 <button type="submit" class="btn btn-sm btn outline-danger w-100">Đánh dấu đã hoàn tiền</button>
 </form>
 <?php endif; ?>
 </div>
 </div>
 </div>
</div>
