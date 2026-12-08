<h1 class="h4 mb-4">Giỏ hàng của bạn</h1>
<?php if (empty($cart['lines'])): ?>
 <div class="alert alert-light border text-center py-5">  Giỏ hàng đang trống. <a href="<?= e(base_url('')) ?>">Tiếp tục mua  sắm</a>.
 </div>
<?php else: ?>
 <div class="row g-4">
 <div class="col-lg-8">
 <div class="table-responsive">
 <table class="table align-middle bg-white">  <thead>
<tr>
 <th>Sản phẩm</th>
 <th>Đơn giá</th>
<th style="width: 160px;">Số lượng</th>
 <th>Thành tiền</th>
<th></th>
 </tr>
</thead>
<tbody>
<?php foreach ($cart['lines'] as $line): ?>
 <tr>
 <td>
 <div class="d-flex align-items-center gap 3">
 <img src="<?=
e(product_image_url($line['image'], 'thumb')) ?>"
 alt="<?= e($line['name']) ?>"
 style="width: 64px; height: 64px;  object-fit: cover;"
 class="rounded border">  <a href="<?=
e(base_url('product/detail/' . $line['product_id'])) ?>" class="text decoration-none text-dark">
 <?= e($line['name']) ?>  </a>
 </div>
 </td>
<td><?= format_vnd($line['price']) ?></td>
<td>
 <form method="POST" action="<?=  e(base_url('cart/update')) ?>" class="d-flex gap-1">
 <?= csrf_field() ?>
<input type="hidden" name="product_id"
value="<?= (int) $line['product_id'] ?>">
 <input type="number" name="quantity"  value="<?= (int) $line['quantity'] ?>"
 min="1" max="<?= (int)  $line['stock'] ?>"
class="form-control form
control-sm" style="width: 70px;">
 <button type="submit" class="btn btn-sm  btn-outline-secondary">Cập nhật</button>
 </form>
 </td>
<td class="text-danger fw-bold"><?=
format_vnd($line['line_total']) ?></td>
 <td>
 <form method="POST" action="<?=  e(base_url('cart/remove')) ?>">
 <?= csrf_field() ?>
<input type="hidden" name="product_id"
value="<?= (int) $line['product_id'] ?>">
 <button type="submit" class="btn btn-sm  btn-outline-danger">Xóa</button>
 </form>
 </td>
 </tr>
 <?php endforeach; ?>
</tbody>
 </table>
 </div>
 <form method="POST" action="<?= e(base_url('cart/clear')) ?>"  onsubmit="return confirm('Xóa toàn bộ giỏ hàng?');">
 <?= csrf_field() ?>
 <button type="submit" class="btn btn-outline-secondary btn sm">Xóa toàn bộ giỏ hàng</button>
 </form>
 </div>
 <div class="col-lg-4">
 <div class="card shadow-sm">
 <div class="card-body">
 <h2 class="h6 mb-3">Mã giảm giá</h2>
 <div class="input-group input-group-sm mb-2">  <input type="text" id="couponCode" class="form control" placeholder="Nhập mã"
 value="<?= e($couponCode) ?>">  <button type="button" id="applyCouponBtn"  class="btn btn-outline-primary">Áp dụng</button>
 </div>
<div id="couponMsg" class="small mb-3">
 <?php if (!empty($pricing['errors'])): ?>  <span class="text-danger"><?= e(implode(' ',  $pricing['errors'])) ?></span>
 <?php elseif (!empty($pricing['coupon'])): ?>  <span class="text-success">Đã áp dụng mã <?=  e($pricing['coupon']['code']) ?>.</span>
 <?php endif; ?>
 </div>
 <h2 class="h6 mb-2">Phương thức vận chuyển</h2>  <div class="form-check">
 <input class="form-check-input shipping-option"  type="radio" name="shipping_method" id="shipStandard"
 value="standard" <?= $shippingMethod ===  'standard' ? 'checked' : '' ?>>
 <label class="form-check-label small"  for="shipStandard">Giao tiêu chuẩn (30.000 đ)</label>
 </div>
<div class="form-check mb-3">
 <input class="form-check-input shipping-option"  type="radio" name="shipping_method" id="shipExpress"
 value="express" <?= $shippingMethod ===  'express' ? 'checked' : '' ?>>
 <label class="form-check-label small"  for="shipExpress">Giao nhanh (50.000 đ)</label>
 </div>
 <hr>
 <div class="d-flex justify-content-between small mb-1">  <span>Tiền hàng</span><span id="sumSubtotal"><?=  format_vnd($pricing['subtotal']) ?></span>
 </div>
<div class="d-flex justify-content-between small mb-1">
 <span>Giảm giá</span><span id="sumDiscount"  class="text-success">-<?= format_vnd($pricing['discount']) ?></span>  </div>
<div class="d-flex justify-content-between small mb-2">
 <span>Phí vận chuyển</span>
 <span id="sumShipping"><?= $pricing['shipping_fee']  > 0 ? format_vnd($pricing['shipping_fee']) : 'Miễn phí' ?></span>
 </div>
<div class="d-flex justify-content-between fw-bold fs-5
border-top pt-2">
 <span>Tổng cộng</span><span id="sumTotal"  class="text-danger"><?= format_vnd($pricing['total']) ?></span>  </div>
 <a href="<?= e(base_url('checkout/index')) ?>"  class="btn btn-primary w-100 mt-3">
 Tiến hành thanh toán
 </a>
 </div>
 </div>
 </div>
 </div>
 <script>
 (function () {
 var applyBtn = document.getElementById('applyCouponBtn');  if (!applyBtn) {
 return;
 }
 function recalc() {
 var code = document.getElementById('couponCode').value;  var shipping =
document.querySelector('input[name="shipping_method"]:checked').value;
 var formData = new FormData();
 formData.append('csrf_token', '<?= e(csrf_token()) ?>');  formData.append('coupon_code', code);
 formData.append('shipping_method', shipping);
 fetch('<?= e(base_url('cart/applyCoupon')) ?>', {  method: 'POST',
 headers: { 'X-Requested-With': 'XMLHttpRequest' },  body: formData
 })
 .then(function (res) { return res.json(); })  .then(function (data) {
 document.getElementById('sumSubtotal').textContent =  data.subtotal_fmt;
 document.getElementById('sumDiscount').textContent = '- ' + data.discount_fmt;
 document.getElementById('sumShipping').textContent =  data.shipping_fee > 0 ? data.shipping_fee_fmt : 'Miễn phí';  document.getElementById('sumTotal').textContent =  data.total_fmt;
 var msg = document.getElementById('couponMsg'); if (data.success && code !== '') {
 msg.innerHTML = '<span class="text-success">Đã áp  dụng mã ' + code.toUpperCase() + '.</span>';
 } else if (data.success) {
 msg.innerHTML = '';
 } else {
 msg.innerHTML = '<span class="text-danger">' +  data.errors.join(' ') + '</span>';
 }
 });
 }
 applyBtn.addEventListener('click', recalc);
 document.querySelectorAll('.shipping-option').forEach(function  (radio) {
 radio.addEventListener('change', recalc);
 });
 })();
 </script>
<?php endif; ?>
