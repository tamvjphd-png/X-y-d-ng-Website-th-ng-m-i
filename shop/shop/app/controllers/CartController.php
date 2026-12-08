<?php
// app/controllers/CartController.php
class CartController extends Controller
{
 public function index(): void
 {
 $cart = CartService::build();
 if ($cart['adjusted']) {
 flash('error', 'Một số sản phẩm trong giỏ đã được điều chỉnh số lượng cho đúng tồn kho hiện tại.');
 }
 if (!empty($cart['removed'])) {
 flash('error', 'Đã bỏ khỏi giỏ hàng vì ngừng kinh doanh hoặc  không còn tồn tại: ' . e(implode(', ', $cart['removed'])));  }
 $shippingMethod = in_array($_SESSION['shipping_method'] ?? '',  ['standard', 'express'], true)
 ? $_SESSION['shipping_method']
 : 'standard';
 $couponCode = (string) ($_SESSION['coupon_code'] ?? '');
 $pricing = PricingService::calculate($cart['lines'], $couponCode,  $shippingMethod);
 // Ma da luu trong session nhung khong con hop le luc nay (vd vua  het han/het luot) -> tu go
 if ($couponCode !== '' && !empty($pricing['errors'])) {  unset($_SESSION['coupon_code']);
 }
 $this->view('cart/index', [
 'pageTitle' => 'Giỏ hàng',
 'cart' => $cart,
 'pricing' => $pricing,
 'shippingMethod' => $shippingMethod,
 'couponCode' => $couponCode,
 ]);
 }
 /** Them san pham vao gio. Ho tro ca goi AJAX (tra JSON) lan gui form  thuong (redirect). */
 public function add(): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 $productId = (int) ($_POST['product_id'] ?? 0);
 $qty = max(1, (int) ($_POST['quantity'] ?? 1));
 $product = Product::find($productId);
 if (!$product || $product['status'] !== 'active') {  $this->respond(false, 'Sản phẩm không tồn tại hoặc đã ngừng  kinh doanh.');
 return;
 }
 $stock = (int) $product['stock'];
 $currentQty = (int) (Cart::items()[$productId] ?? 0);  $newQty = $currentQty + $qty;
 if ($stock <= 0) {
 $this->respond(false, 'Sản phẩm đã hết hàng.');  return;
 }
 if ($newQty > $stock) {
 Cart::setQuantity($productId, $stock);
 $this->respond(true, 'Đã thêm vào giỏ (số lượng được điều chỉnh  về tối đa còn lại: ' . $stock . ').');
 return;
 }
 Cart::add($productId, $qty);
 $this->respond(true, 'Đã thêm vào giỏ hàng.');
 }
 public function update(): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 $productId = (int) ($_POST['product_id'] ?? 0);
 $qty = (int) ($_POST['quantity'] ?? 0);
 $product = Product::find($productId);
 if ($product && $product['status'] === 'active' && $qty > 0) {  $qty = min($qty, (int) $product['stock']);
 Cart::setQuantity($productId, $qty);
 } else {
 Cart::remove($productId);
 }
 $this->redirect('cart/index');
 }
 public function remove(): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 Cart::remove((int) ($_POST['product_id'] ?? 0));  $this->redirect('cart/index');
 }
 public function clear(): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 Cart::clear();
 $this->redirect('cart/index');
 }
 /** AJAX: nhan ma giam gia + phuong thuc van chuyen, tra ve bang tong  ket moi dang JSON */
 public function applyCoupon(): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 $code = trim((string) ($_POST['coupon_code'] ?? ''));  $shippingMethod = in_array($_POST['shipping_method'] ?? '',  ['standard', 'express'], true)
 ? $_POST['shipping_method']
 : 'standard';
 $cart = CartService::build();
 $pricing = PricingService::calculate($cart['lines'], $code,  $shippingMethod);
 $_SESSION['shipping_method'] = $shippingMethod;
 if ($code === '' || !empty($pricing['errors'])) {  unset($_SESSION['coupon_code']);
 } else {
 $_SESSION['coupon_code'] = $code;
 }
 header('Content-Type: application/json; charset=utf-8');  echo json_encode([
 'success' => empty($pricing['errors']),  'errors' => $pricing['errors'],
 'subtotal_fmt' => format_vnd($pricing['subtotal']),
 'discount_fmt' => format_vnd($pricing['discount']),  'shipping_fee' => $pricing['shipping_fee'],  'shipping_fee_fmt' => format_vnd($pricing['shipping_fee']),  'total_fmt' => format_vnd($pricing['total']),  ]);
 exit;
 }
 /** Goi AJAX (co header X-Requested-With) nhan ve JSON; form thuong thi  redirect kem flash. */
 private function respond(bool $success, string $message): void  {
 $isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') ===  'XMLHttpRequest';
 if ($isAjax) {
 header('Content-Type: application/json; charset=utf-8');  echo json_encode([
 'success' => $success,
 'message' => $message,
 'cart_count' => Cart::totalQuantity(),
 ]);
 exit;
 }
 flash($success ? 'success' : 'error', $message);
 $this->redirect('product/detail/' . (int) ($_POST['product_id'] ??  0));
 }
}
