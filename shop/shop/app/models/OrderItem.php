<?php
// app/models/OrderItem.php
class OrderItem extends Model
{
 protected static string $table = 'order_items';
 public static function forOrder(int $orderId): array
 {
 $stmt = static::db()->prepare('SELECT * FROM order_items WHERE  order_id = :oid ORDER BY id ASC');
 $stmt->execute(['oid' => $orderId]);
 return $stmt->fetchAll();
 }
}
