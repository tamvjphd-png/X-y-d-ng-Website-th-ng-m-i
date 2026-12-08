<?php
// app/models/OrderStatusLog.php
class OrderStatusLog extends Model
{
 protected static string $table = 'order_status_logs';
 /** Lich su doi trang thai cua 1 don hang, kem ten nguoi thao tac (neu  co) */
 public static function forOrder(int $orderId): array
 {
 $sql = "SELECT l.*, u.full_name AS changed_by_name
 FROM order_status_logs l
 LEFT JOIN users u ON u.id = l.changed_by
 WHERE l.order_id = :oid
 ORDER BY l.created_at ASC, l.id ASC";
 $stmt = static::db()->prepare($sql);
 $stmt->execute(['oid' => $orderId]);
 return $stmt->fetchAll();
 }
}
