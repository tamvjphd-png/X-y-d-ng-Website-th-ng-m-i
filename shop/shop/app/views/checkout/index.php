<h1 class="h4 mb-4">Thanh toán</h1>
<div class="row g-4">
 <div class="col-lg-7">
 <form method="POST" action="<?= e(base_url('checkout/placeOrder'))  ?>" class="card card-body shadow-sm">
 <?= csrf_field() ?>
 <input type="hidden" name="payment_method" value="cod">
 <h2 class="h6 mb-3">Thông tin giao hàng</h2>
 <div class="mb-3">
 <label class="form-label">Họ tên người nhận</label>  <input type="text" name="receiver_name" class="form control" required
 value="<?= e($user['full_name'] ?? '') ?>">  </div>
 <div class="mb-3">
 <label class="form-label">Số điện thoại</label>  <input type="text" name="phone" class="form-control"  required
 value="<?= e($user['phone'] ?? '') ?>">  </div>
 <div class="mb-3">
 <label class="form-label">Địa chỉ nhận hàng</label>  <textarea name="address" class="form-control" rows="2"  required><?= e($user['address'] ?? '') ?></textarea>
 </div>
 <h2 class="h6 mb-2">Phương thức vận chuyển</h2>  <div class="form-check">
 <input class="form-check-input" type="radio"  name="shipping_method" id="coShipStandard"
 value="standard" <?= $shippingMethod === 'standard'  ? 'checked' : '' ?>>
 <label class="form-check-label small"
for="coShipStandard">Giao tiêu chuẩn (30.000 đ)</label>
 </div>
 <div class="form-check mb-3">
 <input class="form-check-input" type="radio"  name="shipping_method" id="coShipExpress"
 value="express" <?= $shippingMethod === 'express' ?  'checked' : '' ?>>
 <label class="form-check-label small"
for="coShipExpress">Giao nhanh (50.000 đ)</label>
 </div>
 <h2 class="h6 mb-2">Phương thức thanh toán</h2>  <p class="small text-muted mb-3">Thanh toán khi nhận hàng (COD)  — phương thức duy nhất đang hỗ trợ.</p>
 <button type="submit" class="btn btn-primary">Đặt hàng</button>  </form>
 </div>
 <div class="col-lg-5">
 <div class="card shadow-sm">
 <div class="card-body">
 <h2 class="h6 mb-3">Đơn hàng của bạn</h2>  <?php foreach ($cart['lines'] as $line): ?>  <div class="d-flex align-items-center gap-2 mb-2">  <img src="<?= e(product_image_url($line['image'],  'thumb')) ?>" alt="<?= e($line['name']) ?>"
 style="width: 48px; height: 48px; object-fit:  cover;" class="rounded border">
 <div class="flex-grow-1 small">
 <?= e($line['name']) ?> &times; <?= (int)  $line['quantity'] ?>
 </div>
<div class="small text-nowrap"><?=
format_vnd($line['line_total']) ?></div>
 </div>
 <?php endforeach; ?>
 <hr>
 <div class="d-flex justify-content-between small mb-1">  <span>Tiền hàng</span><span><?=
format_vnd($pricing['subtotal']) ?></span>
 </div>
 <div class="d-flex justify-content-between small mb-1">  <span>Giảm giá</span><span class="text-success">-<?=  format_vnd($pricing['discount']) ?></span>
 </div>
 <div class="d-flex justify-content-between small mb-2">  <span>Phí vận chuyển</span>
 <span><?= $pricing['shipping_fee'] > 0 ?  format_vnd($pricing['shipping_fee']) : 'Miễn phí' ?></span>  </div>
 <div class="d-flex justify-content-between fw-bold fs-5  border-top pt-2">
 <span>Tổng cộng</span><span class="text-danger"><?=  format_vnd($pricing['total']) ?></span>
 </div>
 </div>
 </div>
 </div>
</div>
