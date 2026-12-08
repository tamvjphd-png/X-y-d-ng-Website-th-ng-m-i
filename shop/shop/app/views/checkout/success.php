<div class="text-center mb-4">
 <h1 class="h4 text-success">Đặt hàng thành công!</h1>
 <p class="text-muted">Mã đơn hàng của bạn: <strong><?=  e($order['code']) ?></strong></p>
</div>
<div class="card shadow-sm mx-auto" style="max-width: 700px;">  <div class="card-body">
 <h2 class="h6 mb-3">Sản phẩm đã đặt</h2>
 <?php foreach ($order['items'] as $item): ?>
 <div class="d-flex align-items-center gap-2 mb-2">  <img src="<?= e(product_image_url($item['image'], 'thumb'))  ?>" alt="<?= e($item['product_name']) ?>"
 style="width: 48px; height: 48px; object-fit: cover;"  class="rounded border">
 <div class="flex-grow-1 small">
 <?= e($item['product_name']) ?> &times; <?= (int)  $item['quantity'] ?>
 </div>
 <div class="small text-nowrap"><?=
format_vnd($item['line_total']) ?></div>
 </div>
 <?php endforeach; ?>
 <hr>
 <div class="d-flex justify-content-between small mb-1">  <span>Tiền hàng</span><span><?= format_vnd($order['subtotal'])  ?></span>
 </div>
 <div class="d-flex justify-content-between small mb-1">  <span>Giảm giá</span><span class="text-success">-<?=  format_vnd($order['discount']) ?></span>
 </div>
 <div class="d-flex justify-content-between small mb-2">  <span>Phí vận chuyển</span>
 <span><?= $order['shipping_fee'] > 0 ?
format_vnd($order['shipping_fee']) : 'Miễn phí' ?></span>
 </div>
 <div class="d-flex justify-content-between fw-bold fs-5 border-top  pt-2">
 <span>Tổng cộng</span><span class="text-danger"><?=  format_vnd($order['total']) ?></span>
 </div>
 <hr>
 <p class="small mb-1"><strong>Người nhận:</strong> <?=  e($order['receiver_name']) ?> &middot; <?= e($order['phone']) ?></p>  <p class="small mb-0"><strong>Địa chỉ:</strong> <?=  e($order['address']) ?></p>
 </div>
</div>
<div class="text-center mt-4">
 <a href="<?= e(base_url('')) ?>" class="btn btn-outline-primary">Tiếp  tục mua sắm</a>
</div>
