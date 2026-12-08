<?php
// app/services/PricingService.php
// Noi DUY NHAT tinh tien don hang: tien hang, giam gia, phi van chuyen,  tong thanh toan.
// Buoi 8 (dat hang) se dung lai NGUYEN VEN ham calculate() nay, khong viet  lai cong thuc o noi khac.
class PricingService
{
 public const SHIPPING_FEES = [
 'standard' => 30000,
 'express' => 50000,
 ];
 public const FREE_SHIP_THRESHOLD = 500000;
 /**
 * HAM THUAN TUY (pure function): khong doc $_SESSION, khong ghi CSDL,  khong echo.
 * Chi doc Coupon::findByCode() (truy van CHI DOC) de kiem tra ma giam  gia.
 * Nho vay co the goi lai nhieu lan an toan va RAT DE viet kiem thu doc  lap.
 *
 * @param array $cartLines Danh sach dong gio hang (xem  CartService::build()), moi dong
 * can co khoa 'line_total'.  * @param string|null $couponCode Ma giam gia nguoi dung nhap, co the  rong/null.
 * @param string $shippingMethod 'standard' hoac 'express'.  */
 public static function calculate(array $cartLines, ?string $couponCode,  string $shippingMethod): array
 {
 $subtotal = 0.0;
 foreach ($cartLines as $line) {
 $subtotal += (float) ($line['line_total'] ?? 0);  }
 $errors = [];
 $coupon = null;
 $discount = 0.0;
 $couponCode = trim((string) $couponCode);
 if ($couponCode !== '') {
 $found = Coupon::findByCode($couponCode);
 if ($found === null) {
 $errors[] = 'Mã giảm giá không tồn tại.';  } elseif ($found['status'] !== 'active') {
 $errors[] = 'Mã giảm giá đã bị tạm ngưng.';  } else {
 $today = date('Y-m-d');
 if ($today < $found['start_date'] || $today >  $found['end_date']) {
 $errors[] = 'Mã giảm giá đã hết hạn hoặc chưa đến thời  gian áp dụng.';
 } elseif ((int) $found['usage_limit'] > 0 && (int)  $found['used_count'] >= (int) $found['usage_limit']) {
 $errors[] = 'Mã giảm giá đã hết lượt sử dụng.';  } elseif ($subtotal < (float) $found['min_order']) {  $errors[] = 'Đơn hàng chưa đạt giá trị tối thiểu ' .  format_vnd($found['min_order']) . ' để áp dụng mã này.';
 } else {
 $coupon = $found; // qua het cac dieu kien -> ma hop le
 }
 }
 }
 if ($coupon !== null) {
 if ($coupon['type'] === 'percent') {
 $discount = $subtotal * ((float) $coupon['value'] / 100);  if ($coupon['max_discount'] !== null) {
 $discount = min($discount, (float)
$coupon['max_discount']);
 }
 } else { // 'fixed'
 $discount = (float) $coupon['value'];
 }
 // Giam gia KHONG BAO GIO duoc vuot tien hang, bat ke loai giam  gia nao
 $discount = min($discount, $subtotal);
 }
 $shippingFee = self::SHIPPING_FEES[$shippingMethod] ??  self::SHIPPING_FEES['standard'];
 if ($subtotal >= self::FREE_SHIP_THRESHOLD) {
 $shippingFee = 0;
 }
 $total = $subtotal - $discount + $shippingFee;
 return [
 'subtotal' => $subtotal,
 'discount' => $discount,
 'shipping_fee' => $shippingFee,
 'total' => $total,
 'coupon' => $coupon,
 'errors' => $errors,
 ];
 }
}
