<?php
// app/models/Review.php
class Review extends Model
{
 protected static string $table = 'reviews';
 /** Da danh gia san pham nay chua */
 public static function hasReviewed(int $userId, int $productId): bool  {
 $stmt = static::db()->prepare('SELECT COUNT(*) FROM reviews WHERE  user_id = :uid AND product_id = :pid');
 $stmt->execute(['uid' => $userId, 'pid' => $productId]);  return ((int) $stmt->fetchColumn()) > 0;
 }
 /**
 * Du dieu kien danh gia hay khong: tung mua san pham nay trong MOT don  da DELIVERED,
 * VA chua danh gia lan nao. Kiem tra o DAY, phia may chu - KHONG tin  bat ky nut/co an nao
 * gui tu trinh duyet.
 */
 public static function canReview(int $userId, int $productId): bool  {
 if (self::hasReviewed($userId, $productId)) {
 return false;
 }
 $sql = "SELECT COUNT(*) FROM order_items oi
 JOIN orders o ON o.id = oi.order_id
 WHERE o.user_id = :uid AND oi.product_id = :pid AND  o.status = 'DELIVERED'";
 $stmt = static::db()->prepare($sql);
 $stmt->execute(['uid' => $userId, 'pid' => $productId]);  return ((int) $stmt->fetchColumn()) > 0;
 }
 /** Danh sach danh gia cua 1 san pham, kem ten nguoi danh gia, moi nhat  truoc */
 public static function forProduct(int $productId): array  {
 $sql = "SELECT r.*, u.full_name
 FROM reviews r
 JOIN users u ON u.id = r.user_id
 WHERE r.product_id = :pid
 ORDER BY r.created_at DESC";
 $stmt = static::db()->prepare($sql);
 $stmt->execute(['pid' => $productId]);
 return $stmt->fetchAll();
 }
 /** Diem trung binh (lam tron 1 chu so) va tong so luot danh gia cua 1
san pham */
 public static function summaryForProduct(int $productId): array  {
 $stmt = static::db()->prepare('SELECT AVG(rating) AS avg_rating,  COUNT(*) AS total FROM reviews WHERE product_id = :pid');  $stmt->execute(['pid' => $productId]);
 $row = $stmt->fetch();
 return [
 'avg' => $row['total'] > 0 ? round((float)
$row['avg_rating'], 1) : null,
 'total' => (int) $row['total'],
 ];
 }
}
