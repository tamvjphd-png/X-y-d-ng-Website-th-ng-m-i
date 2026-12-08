<?php
// app/services/ReportService.php
// TAP TRUNG moi truy van thong ke/bao cao vao MOT noi - AdminReportController va AdminCustomerController chi goi, khong tu viet SQL thong ke rai rac o  controller.
class ReportService
{
 /** Doanh thu theo TUNG NGAY trong khoang [from, to], CHI TINH don da  DELIVERED */
 public static function revenueByDay(string $from, string $to): array  {
 $sql = "SELECT DATE(created_at) AS day, SUM(total) AS revenue,  COUNT(*) AS order_count
 FROM orders
 WHERE status = 'DELIVERED' AND DATE(created_at) BETWEEN  :from AND :to
 GROUP BY DATE(created_at)
 ORDER BY day ASC";
 $stmt = Database::getInstance()->prepare($sql);
 $stmt->execute(['from' => $from, 'to' => $to]);
 return $stmt->fetchAll();
 }
 /** Doanh thu theo TUNG THANG trong 1 nam, CHI TINH don da DELIVERED */  public static function revenueByMonth(int $year): array  {
 $sql = "SELECT MONTH(created_at) AS month, SUM(total) AS revenue,  COUNT(*) AS order_count
 FROM orders
 WHERE status = 'DELIVERED' AND YEAR(created_at) = :year  GROUP BY MONTH(created_at)
 ORDER BY month ASC";
 $stmt = Database::getInstance()->prepare($sql);
 $stmt->execute(['year' => $year]);
 return $stmt->fetchAll();
 }
 /** So don theo TUNG trang thai - dung ve bieu do cot o dashboard */  public static function ordersByStatus(): array
 {
 return Database::getInstance()->query('SELECT status, COUNT(*) AS  total FROM orders GROUP BY status')->fetchAll();
 }
 /** Top N san pham ban chay nhat, dua tren sold_count (da duoc  OrderService duy tri dung tu Buoi 8) */
 public static function topSellingProducts(int $limit = 5): array  {
 $sql = "SELECT p.id, p.name, p.sold_count, pi.file_name AS image  FROM products p
 LEFT JOIN product_images pi ON pi.product_id = p.id AND  pi.is_primary = 1
 WHERE p.sold_count > 0
 ORDER BY p.sold_count DESC
 LIMIT :limit";
 $stmt = Database::getInstance()->prepare($sql);
 $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);  $stmt->execute();
 return $stmt->fetchAll();
 }
 /** San pham DANG BAN co ton kho duoi nguong, it nhat truoc - dung cho  widget tren dashboard */
 public static function lowStockProducts(int $threshold = 5, int $limit = 10): array
 {
 $sql = "SELECT p.id, p.name, p.stock, pi.file_name AS image
 FROM products p
 LEFT JOIN product_images pi ON pi.product_id = p.id AND  pi.is_primary = 1
 WHERE p.status = 'active' AND p.stock < :threshold  ORDER BY p.stock ASC
 LIMIT :limit";
 $stmt = Database::getInstance()->prepare($sql);
 $stmt->bindValue(':threshold', $threshold, PDO::PARAM_INT);  $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);  $stmt->execute();
 return $stmt->fetchAll();
 }
 /** Danh sach khach hang (role='customer') kem tong so don va tong chi  tieu (don da DELIVERED) */
 public static function customerStats(): array
 {
 $sql = "SELECT u.id, u.full_name, u.email, u.created_at,  COUNT(o.id) AS order_count,
COALESCE(SUM(CASE WHEN o.status = 'DELIVERED' THEN
o.total ELSE 0 END), 0) AS total_spent
 FROM users u
 LEFT JOIN orders o ON o.user_id = u.id
 WHERE u.role = 'customer'
 GROUP BY u.id, u.full_name, u.email, u.created_at  ORDER BY total_spent DESC";
 return Database::getInstance()->query($sql)->fetchAll();  }
 /** Toan bo lich su don hang cua MOT khach, moi nhat truoc - dung cho  trang chi tiet khach hang */
 public static function customerOrderHistory(int $userId): array  {
 $stmt = Database::getInstance()->prepare('SELECT * FROM orders  WHERE user_id = :uid ORDER BY created_at DESC');
 $stmt->execute(['uid' => $userId]);
 return $stmt->fetchAll();
 }
 /**
 * Doi chieu du lieu anh san pham giua CSDL va O DIA. Phan "thieu tep  tren dia" BAT BUOC
 * phai lam bang PHP (vong lap + file_exists()), vi CSDL hoan toan  khong biet gi ve he thong
 * tep - mot ban ghi product_images van "hop le" du tep that su da bi  xoa thu cong tren dia.
 */
 public static function imageAudit(): array
 {
 $db = Database::getInstance();
 $noImageCount = (int) $db->query(
 "SELECT COUNT(*) FROM products p
 WHERE NOT EXISTS (SELECT 1 FROM product_images pi WHERE  pi.product_id = p.id)"
 )->fetchColumn();
 // Dung bang dan xuat (derived table) de loc theo image_count o  WHERE ngoai - vua dung
 // cho ca MySQL lan SQLite (khong dung HAVING khong co GROUP BY, de  gay nham lan).
 $fewImageSql = "SELECT * FROM (
 SELECT p.id, p.name,
 (SELECT COUNT(*) FROM product_images pi  WHERE pi.product_id = p.id) AS image_count
 FROM products p
WHERE p.status = 'active'
 ) t
WHERE t.image_count < 2
ORDER BY t.image_count ASC, t.name ASC";
 $fewImageProducts = $db->query($fewImageSql)->fetchAll();
 $totalImages = (int) $db->query('SELECT COUNT(*) FROM  product_images')->fetchColumn();
 $allImages = $db->query(
 "SELECT pi.id, pi.product_id, pi.file_name, p.name AS  product_name
 FROM product_images pi
 JOIN products p ON p.id = pi.product_id"
 )->fetchAll();
 $missingFileProducts = [];
 foreach ($allImages as $img) {
 $mainPath = __DIR__ . '/../../public/uploads/products/' . $img['file_name'];
 $thumbPath = __DIR__ . '/../../public/uploads/products/thumbs/' . $img['file_name'];
 if (!file_exists($mainPath) || !file_exists($thumbPath)) {  $missingFileProducts[] = $img;
 }
 }
 return [
 'no_image_count' => $noImageCount,
 'few_image_products' => $fewImageProducts,
 'missing_file_products' => $missingFileProducts,  'total_images' => $totalImages,
 ];
 }
}
