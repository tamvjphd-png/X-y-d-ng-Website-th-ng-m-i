<?php
// app/services/PaymentService.php
// Xu ly thong bao (callback) tu cong thanh toan. YEU CAU BAT BUOC: idempotent - cung mot
// transaction_ref du duoc goi lai bao nhieu lan cung chi duoc XU LY DUNG  MOT LAN.
class PaymentService
{
 public static function handleCallback(int $orderId, string  $transactionRef, string $status, float $amount): void
 {
 $db = Database::getInstance();
 try {
 $db->prepare(
 'INSERT INTO payments (order_id, method, amount,  transaction_ref, status, paid_at)
 VALUES (:order_id, \'online\', :amount, :ref, :status,  CURRENT_TIMESTAMP)'
 )->execute([
 'order_id' => $orderId,
 'amount' => $amount,
 'ref' => $transactionRef,
 'status' => $status,
 ]);
 } catch (PDOException $e) {
 // SQLSTATE 23000 = vi pham rang buoc toan ven (o day la UNIQUE  tren transaction_ref).
 // Nghia la thong bao NAY DA DUOC XU LY TRUOC DO (cong thanh  toan goi lai do mang cham,
 // nguoi dung bam lai nut...) - coi nhu DA XONG, khong lam gi  them, KHONG nem loi ra ngoai.
 // Day la cach lam DUNG: de CHINH rang buoc UNIQUE cua CSDL dam  bao duy nhat, KHONG tu
 // SELECT kiem tra "da co chua" roi moi INSERT - cach do van co  "khoang ho" y het
 // tinh huong tranh mua da hoc o Buoi 8 (hai yeu cau cung kiem  tra "chua co" roi cung INSERT).
 if ($e->getCode() === '23000') {
 return;
 }
 throw $e;
 }
 if ($status === 'success') {
 $db->prepare("UPDATE orders SET payment_status = 'PAID' WHERE  id = :id AND payment_status = 'UNPAID'")
 ->execute(['id' => $orderId]);
 }
 }
}
