<h1 class="h4 mb-4">Đơn hàng của tôi</h1>
<?php if (empty($result['items'])): ?>
 <div class="alert alert-light border text-center py-5">  Bạn chưa có đơn hàng nào. <a href="<?= e(base_url('')) ?>">Tiếp tục  mua sắm</a>.
 </div>
<?php else: ?>
 <div class="table-responsive">
 <table class="table bg-white align-middle">
 <thead>
 <tr>
 <th>Mã đơn</th>
 <th>Ngày đặt</th>
 <th>Tổng tiền</th>
 <th>Trạng thái</th>
 <th></th>
 </tr>
 </thead>
 <tbody>
 <?php foreach ($result['items'] as $order): ?>  <tr>
 <td><?= e($order['code']) ?></td>
 <td><?= e(date('d/m/Y H:i',
strtotime($order['created_at']))) ?></td>
 <td class="text-danger fw-bold"><?=
format_vnd($order['total']) ?></td>
 <td><?= order_status_badge($order['status']) ?></td> <td>
 <a href="<?= e(base_url('order/detail/' .  $order['id'])) ?>" class="btn btn-sm btn-outline-primary">Xem</a>  </td>
 </tr>
 <?php endforeach; ?>
 </tbody>
 </table>
 </div>
 <?= pagination_html($result['page'], $result['totalPages'],  'order/history') ?>
<?php endif; ?>
