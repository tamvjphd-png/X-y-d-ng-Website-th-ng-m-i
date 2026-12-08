<?php
// Tien trinh don hang dang HIEN THI DANG BUOC - chi ve khi don CHUA bi  huy.
$steps = ['PENDING' => 'Chờ xác nhận', 'CONFIRMED' => 'Đã xác nhận',  'SHIPPING' => 'Đang giao', 'DELIVERED' => 'Đã giao'];
$stepKeys = array_keys($steps);
$currentIndex = array_search($order['status'], $stepKeys, true); ?>
<div class="d-flex justify-content-between align-items-center mb-3">  <h1 class="h4 mb-0">Đơn hàng <?= e($order['code']) ?></h1>  <?= order_status_badge($order['status']) ?>
</div>
<?php if ($order['status'] === 'CANCELLED'): ?>
 <div class="alert alert-secondary">Đơn hàng này đã bị hủy.</div> <?php else: ?>
 <div class="d-flex justify-content-between mb-4">
 <?php foreach ($steps as $key => $label): ?>
 <?php $idx = array_search($key, $stepKeys, true); ?>  <div class="text-center flex-fill">
 <div class="rounded-circle mx-auto mb-1 d-flex align-items center justify-content-center
 <?= $idx <= $currentIndex ? 'bg-primary text white' : 'bg-light border' ?>"
 style="width: 32px; height: 32px;">
 <?= $idx + 1 ?>
 </div>
 <div class="small <?= $idx === $currentIndex ? 'fw-bold' :  'text-muted' ?>"><?= e($label) ?></div>
 </div>
 <?php endforeach; ?>
 </div>
<?php endif; ?>
<div class="row g-4">
 <div class="col-lg-7">
 <div class="card shadow-sm mb-3">
 <div class="card-body">
 <h2 class="h6 mb-3">Sản phẩm</h2>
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
 <div class="d-flex justify-content-between small mb-1">  <span>Tiền hàng</span><span><?=
format_vnd($order['subtotal']) ?></span>
 </div>
 <div class="d-flex justify-content-between small mb-1">  <span>Giảm giá</span><span class="text-success">-<?=  format_vnd($order['discount']) ?></span>
 </div>
 <div class="d-flex justify-content-between small mb-2">  <span>Phí vận chuyển</span>
 <span><?= $order['shipping_fee'] > 0 ?  format_vnd($order['shipping_fee']) : 'Miễn phí' ?></span>
 </div>
 <div class="d-flex justify-content-between fw-bold fs-5  border-top pt-2">
 <span>Tổng cộng</span><span class="text-danger"><?=  format_vnd($order['total']) ?></span>
 </div>
 </div>
 </div>
 <?php if ($order['status'] === 'PENDING'): ?>
 <form method="POST" action="<?= e(base_url('order/cancel/' .  $order['id'])) ?>"
 onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng  này?');">
 <?= csrf_field() ?>
 <button type="submit" class="btn btn-outline-danger btn sm">Hủy đơn hàng</button>
 </form>
 <?php endif; ?>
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
 <h2 class="h6 mb-2">Vận chuyển</h2>
 <?php if ($order['shipping_carrier'] ||  $order['tracking_code']): ?>
 <p class="small mb-1">Đơn vị vận chuyển: <?=  e($order['shipping_carrier'] ?: 'Chưa cập nhật') ?></p>
 <p class="small mb-0">Mã vận đơn: <?=  e($order['tracking_code'] ?: 'Chưa cập nhật') ?></p>
 <?php else: ?>
 <p class="small text-muted mb-0">Đơn vị bán hàng chưa  cập nhật thông tin vận chuyển.</p>
 <?php endif; ?>
 </div>
 </div>
 <div class="card shadow-sm">
 <div class="card-body">
 <h2 class="h6 mb-2">Thanh toán</h2>
 <p class="small mb-2">
 Phương thức: <?= $order['payment_method'] === 'cod' ?  'Thanh toán khi nhận hàng (COD)' : 'Thanh toán online' ?><br>  Trạng thái:
<?php
$payLabel = ['UNPAID' => 'Chưa thanh toán', 'PAID' =>
'Đã thanh toán', 'REFUNDED' => 'Đã hoàn tiền'];
 echo e($payLabel[$order['payment_status']] ??  $order['payment_status']);
 ?>
 </p>
 <?php if ($order['payment_status'] === 'UNPAID' &&  $order['status'] !== 'CANCELLED'): ?>
 <a href="<?= e(base_url('payment/simulate/' .  $order['id'])) ?>" class="btn btn-sm btn-outline-primary">  Giả lập thanh toán online
 </a>
 <?php endif; ?>
 </div>
 </div>
 </div>
</div>
