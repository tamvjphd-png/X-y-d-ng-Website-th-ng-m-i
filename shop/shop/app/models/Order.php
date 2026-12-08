<?php
// app/models/Order.php
class Order extends Model
{
 protected static string $table = 'orders';
 /** Lay 1 don hang kem day du cac dong chi tiet va anh dai dien HIEN  TAI cua tung san pham */
 public static function findWithItems(int $id): ?array
 {
 $order = static::find($id);
 if (!$order) {
 return null;
 }
 $items = OrderItem::forOrder($id);
 // Lay anh dai dien HIEN TAI (khong phai anh tai thoi diem mua) cho  tung dong,
 // dung lai ky thuat lay nhieu san pham trong 1 truy van da hoc o  Buoi 6.
 $products = Product::findManyWithImage(array_column($items,  'product_id'));
 foreach ($items as &$item) {
 $item['image'] = $products[$item['product_id']]['image'] ??  null;
 }
 unset($item);
 $order['items'] = $items;
 return $order;
 }
 /** Danh sach don hang cua MOT khach, moi nhat truoc, co phan trang - dung cho trang lich su mua hang */
 public static function paginateByUser(int $userId, int $page = 1, int  $perPage = 10): array
 {
 $page = max(1, $page);
 $perPage = max(1, $perPage);
 $offset = ($page - 1) * $perPage;
 $countStmt = static::db()->prepare('SELECT COUNT(*) FROM orders  WHERE user_id = :uid');
 $countStmt->execute(['uid' => $userId]);
 $total = (int) $countStmt->fetchColumn();
 $stmt = static::db()->prepare(
 'SELECT * FROM orders WHERE user_id = :uid ORDER BY created_at  DESC LIMIT :limit OFFSET :offset'
 );
 $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);  $stmt->execute();
 $items = $stmt->fetchAll();
 return [
 'items' => $items,
 'total' => $total,
 'page' => $page,
 'perPage' => $perPage,
 'totalPages' => $total > 0 ? (int) ceil($total / $perPage) : 1,  ];
 }
 /** Danh sach don hang cho trang quan tri, loc theo trang thai/ma  don/khoang ngay, co phan trang */
 public static function searchAdmin(array $filters, int $page = 1, int  $perPage = 15): array
 {
 $where = ['1=1'];
 $params = [];
 // Whitelist trang thai bang chinh OrderStatusMachine::TRANSITIONS  - cung ky thuat
 // whitelist da dung cho Product::SORT_OPTIONS o Buoi 5, tranh loc  theo gia tri rac.
 $status = (string) ($filters['status'] ?? '');
 if ($status !== '' && array_key_exists($status,
OrderStatusMachine::TRANSITIONS)) {
 $where[] = 'status = :status';
 $params['status'] = $status;
 }
 $code = trim((string) ($filters['code'] ?? ''));
 if ($code !== '') {
 $where[] = 'code LIKE :code';
 $params['code'] = '%' . $code . '%';
 }
 $dateFrom = (string) ($filters['date_from'] ?? '');  if ($dateFrom !== '') {
 $where[] = 'DATE(created_at) >= :date_from';
 $params['date_from'] = $dateFrom;
 }
 $dateTo = (string) ($filters['date_to'] ?? '');
 if ($dateTo !== '') {
 $where[] = 'DATE(created_at) <= :date_to';
 $params['date_to'] = $dateTo;
 }
 $whereSql = implode(' AND ', $where);
 $page = max(1, $page);
 $perPage = max(1, $perPage);
 $offset = ($page - 1) * $perPage;
 $countStmt = static::db()->prepare("SELECT COUNT(*) FROM orders  WHERE {$whereSql}");
 $countStmt->execute($params);
 $total = (int) $countStmt->fetchColumn();
 $sql = "SELECT * FROM orders WHERE {$whereSql} ORDER BY created_at  DESC LIMIT :limit OFFSET :offset";
 $stmt = static::db()->prepare($sql);
 foreach ($params as $key => $value) {
 $stmt->bindValue(':' . $key, $value);
 }
 $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);  $stmt->execute();
 $items = $stmt->fetchAll();
 return [
 'items' => $items,
 'total' => $total,
 'page' => $page,
 'perPage' => $perPage,
 'totalPages' => $total > 0 ? (int) ceil($total / $perPage) : 1,  ];
 }
}
