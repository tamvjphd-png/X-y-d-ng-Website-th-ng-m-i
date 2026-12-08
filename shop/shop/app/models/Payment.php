<?php
// app/models/Payment.php
class Payment extends Model
{
 protected static string $table = 'payments';
 public static function forOrder(int $orderId): array
 {
 $stmt = static::db()->prepare('SELECT * FROM payments WHERE  order_id = :oid ORDER BY paid_at DESC');
 $stmt->execute(['oid' => $orderId]);
 return $stmt->fetchAll();
 }
}
