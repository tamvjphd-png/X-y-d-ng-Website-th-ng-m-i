<h1 class="h4 mb-4">Giả lập cổng thanh toán</h1>
<div class="card shadow-sm mx-auto" style="max-width: 500px;">  <div class="card-body text-center">
 <p>Đơn hàng: <strong><?= e($order['code']) ?></strong></p>  <p>Số tiền cần thanh toán: <strong class="text-danger"><?=  format_vnd($order['total']) ?></strong></p>
 <p class="text-muted small">
 Đây là trang <strong>mô phỏng</strong>, thay cho một cổng thanh  toán thật (VNPay, Momo...).
 Mã giao dịch <code><?= e($transactionRef) ?></code> chỉ được  sinh một lần cho lượt thanh toán này;
 dù bấm nút nào dưới đây, hoặc lỡ bấm trùng do mạng chậm, hệ thống cũng không xử lý trùng.
 </p>
 <div class="d-flex gap-2 justify-content-center mt-3">  <form method="POST" action="<?= e(base_url('payment/callback'))  ?>">
 <?= csrf_field() ?>
 <input type="hidden" name="order_id" value="<?= (int)  $order['id'] ?>">
 <input type="hidden" name="transaction_ref" value="<?=  e($transactionRef) ?>">
 <input type="hidden" name="result" value="success">  <button type="submit" class="btn btn-success">Thanh toán  THÀNH CÔNG</button>
 </form>
 <form method="POST" action="<?= e(base_url('payment/callback'))  ?>">
 <?= csrf_field() ?>
 <input type="hidden" name="order_id" value="<?= (int)  $order['id'] ?>">
 <input type="hidden" name="transaction_ref" value="<?=  e($transactionRef) ?>">
 <input type="hidden" name="result" value="failed">  <button type="submit" class="btn btn-outline-danger">Thanh  toán THẤT BẠI</button>
 </form>
 </div>
 </div>
</div>
