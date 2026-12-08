<?php
// app/services/OrderService.php
// Tao don hang va doi trang thai don hang - CA HAI deu chay trong  transaction, vi ca hai
// deu co the lam thay doi ton kho (tao don: tru kho; huy don: hoan kho).
class OrderService
{
 /**
 * @param array $cartLines Danh sach dong gio hang (tu  CartService::build()['lines']),
 * chi can khoa 'product_id' va 'quantity' o  day la du dung.
 * @param array $shippingInfo ['receiver_name', 'phone', 'address']  * @return int ID don hang vua tao
 * @throws RuntimeException Khi khong the dat hang (het hang, ma giam  gia khong hop le...)
 */
 public static function placeOrder(
 int $userId,
 array $cartLines,
 ?string $couponCode,
 string $shippingMethod,
 array $shippingInfo
 ): int {
 if (empty($cartLines)) {
 throw new RuntimeException('Giỏ hàng trống, không thể đặt  hàng.');
 }
 $db = Database::getInstance();
 $db->beginTransaction();
 try {
 // ----- Buoc 1: KHOA va DOC LAI tung san pham trong gio bang  SELECT ... FOR UPDATE -----
 $freshLines = [];
 foreach ($cartLines as $line) {
 $productId = (int) $line['product_id'];
 $qty = (int) $line['quantity'];
 $stmt = $db->prepare('SELECT * FROM products WHERE id = :id  FOR UPDATE');
 $stmt->execute(['id' => $productId]);
 $product = $stmt->fetch();
 if (!$product) {
 throw new RuntimeException('Một sản phẩm trong giỏ hàng  không còn tồn tại.');
 }
 if ($product['status'] !== 'active') {
 throw new RuntimeException('Sản phẩm "' .  $product['name'] . '" đã ngừng kinh doanh.');
 }
 if ((int) $product['stock'] < $qty) {
 throw new RuntimeException(
 'Sản phẩm "' . $product['name'] . '" chỉ còn ' .  $product['stock'] . ' sản phẩm trong kho.'
 );
 }
 $freshLines[$productId] = [
 'product_id' => $productId,
'quantity' => $qty,
 'line_total' => (float) $product['price'] * $qty, 'product' => $product,
 ];
 }
 // ----- Buoc 2: tinh lai tien bang PricingService voi gia MOI  NHAT vua khoa duoc -----
 $pricing = PricingService::calculate(array_values($freshLines),  $couponCode, $shippingMethod);
 if (!empty($pricing['errors'])) {
 throw new RuntimeException(implode(' ',
$pricing['errors']));
 }
 // ----- Buoc 3: tao don voi trang thai PENDING -----
$code = self::generateOrderCode($db);
 $orderStmt = $db->prepare(
 'INSERT INTO orders (code, user_id, receiver_name, phone,  address, shipping_method,
 shipping_fee, subtotal, discount, total, coupon_id,  payment_method, status, created_at)
 VALUES (:code, :user_id, :receiver_name, :phone, :address,  :shipping_method,
 :shipping_fee, :subtotal, :discount, :total,  :coupon_id, :payment_method, \'PENDING\', NOW())'
 );
 $orderStmt->execute([
 'code' => $code,
 'user_id' => $userId,
 'receiver_name' => $shippingInfo['receiver_name'],  'phone' => $shippingInfo['phone'],  'address' => $shippingInfo['address'],  'shipping_method' => $shippingMethod,
 'shipping_fee' => $pricing['shipping_fee'],  'subtotal' => $pricing['subtotal'],  'discount' => $pricing['discount'],  'total' => $pricing['total'],
 'coupon_id' => $pricing['coupon']['id'] ?? null,  'payment_method' => 'cod',
 ]);
 $orderId = (int) $db->lastInsertId();
 // ----- Buoc 4: tao chi tiet don (snapshot ten + gia) VA tru  ton kho -----
 $itemStmt = $db->prepare(
 'INSERT INTO order_items (order_id, product_id,  product_name, price, quantity, line_total)
 VALUES (:order_id, :product_id, :product_name, :price,  :quantity, :line_total)'
 );
 foreach ($freshLines as $productId => $line) {  $product = $line['product'];
 $itemStmt->execute([
 'order_id' => $orderId,
'product_id' => $productId,
'product_name' => $product['name'],
'price' => $product['price'],
'quantity' => $line['quantity'],
'line_total' => $line['line_total'],
 ]);
 // Dung hai ten placeholder khac nhau (:qty1, :qty2) du  cung mot gia tri -
 // PDO ket noi toi MySQL that KHONG cho phep dung lai 1 ten  tham so hai lan
 // trong cung 1 cau lenh.
 $db->prepare('UPDATE products SET stock = stock - :qty1,  sold_count = sold_count + :qty2 WHERE id = :id')
 ->execute(['qty1' => $line['quantity'], 'qty2' =>  $line['quantity'], 'id' => $productId]);
 }
 // ----- Buoc 5: tang luot dung ma giam gia (neu co) -----
if ($pricing['coupon'] !== null) {
 $db->prepare('UPDATE coupons SET used_count = used_count +  1 WHERE id = :id')
 ->execute(['id' => $pricing['coupon']['id']]);  }
 $db->commit();
 return $orderId;
 } catch (Throwable $e) {
 $db->rollBack();
 throw $e;
 }
 }
 /**
 * Doi trang thai don hang trong MOT transaction. Dung LAI  OrderStatusMachine::can() de
 * kiem tra hop le - KHONG tu viet dieu kien if/else kiem tra trang  thai o day hay o
 * controller. Khi chuyen sang CANCELLED: hoan lai ton kho cho tung  dong san pham.
 * Khi chuyen sang DELIVERED voi don COD: coi nhu da thu duoc tien,  danh dau payment_status = PAID
 * va ghi 1 dong vao payments cho nhat quan voi cong thanh toan mo  phong o Buoc 7.
 *
 * @throws RuntimeException Khi don khong ton tai hoac buoc chuyen  trang thai khong hop le
 */
 public static function changeStatus(int $orderId, string $newStatus,  ?int $changedBy, ?string $note = null): void
 {
 $db = Database::getInstance();
 $db->beginTransaction();
 try {
 $stmt = $db->prepare('SELECT * FROM orders WHERE id = :id FOR  UPDATE');
 $stmt->execute(['id' => $orderId]);
 $order = $stmt->fetch();
 if (!$order) {
 throw new RuntimeException('Đơn hàng không tồn tại.');  }
 $oldStatus = $order['status'];
 if (!OrderStatusMachine::can($oldStatus, $newStatus)) {  throw new RuntimeException("Không thể chuyển đơn hàng từ trạng thái {$oldStatus} sang {$newStatus}.");
 }
 // Huy don -> hoan lai ton kho cho tung dong san pham bang bieu  thuc SQL nguyen tu,
 // dung ky thuat giong het luc TRU kho khi tao don (chi doi dau  + thanh -).
 if ($newStatus === 'CANCELLED') {
 $itemsStmt = $db->prepare('SELECT product_id, quantity FROM  order_items WHERE order_id = :oid');
 $itemsStmt->execute(['oid' => $orderId]);  foreach ($itemsStmt->fetchAll() as $item) {  $db->prepare('UPDATE products SET stock = stock + :qty  WHERE id = :pid')
 ->execute(['qty' => $item['quantity'], 'pid' =>  $item['product_id']]);
 }
 }
 $updateFields = ['status' => $newStatus];
 if ($newStatus === 'DELIVERED' && $order['payment_method'] ===  'cod' && $order['payment_status'] === 'UNPAID') {
 $updateFields['payment_status'] = 'PAID';
 $db->prepare(
 'INSERT INTO payments (order_id, method, amount,  transaction_ref, status, paid_at)
 VALUES (:order_id, \'cod\', :amount, :ref,  \'success\', CURRENT_TIMESTAMP)'
 )->execute([
 'order_id' => $orderId,
'amount' => $order['total'],
'ref' => 'COD-' . $order['code'],
 ]);
 }
 $setSql = implode(', ', array_map(fn($col) => "{$col} =
:{$col}", array_keys($updateFields)));
 $updateFields['id'] = $orderId;
 $db->prepare("UPDATE orders SET {$setSql} WHERE id = :id")->execute($updateFields);
 $db->prepare(
 'INSERT INTO order_status_logs (order_id, old_status,  new_status, changed_by, note, created_at)
 VALUES (:order_id, :old_status, :new_status, :changed_by,  :note, CURRENT_TIMESTAMP)'
 )->execute([
 'order_id' => $orderId,
 'old_status' => $oldStatus,
 'new_status' => $newStatus,
 'changed_by' => $changedBy,
 'note' => $note,
 ]);
 $db->commit();
 } catch (Throwable $e) {
 $db->rollBack();
 throw $e;
 }
 }
 /** Sinh ma don dang DH + ngay + so tu tang trong ngay, vi du  DH20261023-0001 */
 private static function generateOrderCode(PDO $db): string  {
 $prefix = 'DH' . date('Ymd');
 $stmt = $db->prepare('SELECT COUNT(*) FROM orders WHERE code LIKE  :prefix');
 $stmt->execute(['prefix' => $prefix . '%']);
 $countToday = (int) $stmt->fetchColumn() + 1;
 return $prefix . '-' . str_pad((string) $countToday, 4, '0',  STR_PAD_LEFT);
 }
}
