<?php
// app/models/Coupon.php
class Coupon extends Model
{
 protected static string $table = 'coupons';
 /** Tim ma giam gia theo code, khong phan biet hoa/thuong (luon chuan  hoa ve chu HOA) */
 public static function findByCode(string $code): ?array  {
 $stmt = static::db()->prepare('SELECT * FROM coupons WHERE code =  :code LIMIT 1');
 $stmt->execute(['code' => strtoupper(trim($code))]);  $row = $stmt->fetch();
 return $row === false ? null : $row;
 }
 /** Danh sach ma DANG con hieu luc tai thoi diem hien tai - dung cho  khoi "Khuyen mai" tren trang chu */
 public static function activeList(): array
 {
 $today = date('Y-m-d');
 // Luu y: KHONG dung chung MOT ten placeholder (:today) hai lan  trong cung 1 cau lenh.
 // PDO ket noi toi MySQL that KHONG cho phep dung lai cung ten tham  so nhieu lan - phai
 // dat hai ten khac nhau (:today_start, :today_end) du gia tri  truyen vao la nhu nhau.
 $sql = "SELECT * FROM coupons
 WHERE status = 'active' AND start_date <= :today_start AND  end_date >= :today_end
 AND (usage_limit = 0 OR used_count < usage_limit)  ORDER BY created_at DESC";
 $stmt = static::db()->prepare($sql);
 $stmt->execute(['today_start' => $today, 'today_end' => $today]);  return $stmt->fetchAll();
 }
 public static function codeExists(string $code, ?int $excludeId =  null): bool
 {
 $sql = 'SELECT COUNT(*) FROM coupons WHERE code = :code';  $params = ['code' => strtoupper(trim($code))];
 if ($excludeId !== null) {
 $sql .= ' AND id != :id';
 $params['id'] = $excludeId;
 }
 $stmt = static::db()->prepare($sql);
 $stmt->execute($params);
 return ((int) $stmt->fetchColumn()) > 0;
 }
}
