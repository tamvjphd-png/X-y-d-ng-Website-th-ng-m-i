<?php
// app/controllers/admin/AdminInventoryController.php
class AdminInventoryController extends AdminController
{
 private const LOW_STOCK_THRESHOLD = 5;
 public function index(): void
 {
 $lowStockOnly = isset($_GET['low_stock']);
 $sql = "SELECT p.*, pi.file_name AS image
 FROM products p
 LEFT JOIN product_images pi ON pi.product_id = p.id AND  pi.is_primary = 1
 WHERE p.status = 'active'";
 if ($lowStockOnly) {
 $sql .= ' AND p.stock < ' . self::LOW_STOCK_THRESHOLD;  }
 $sql .= ' ORDER BY p.stock ASC';
 $products = Database::getInstance()->query($sql)->fetchAll();
 $this->view('admin/inventory/index', [
 'pageTitle' => 'Quản lý tồn kho',
 'products' => $products,
 'lowStockOnly' => $lowStockOnly,
 'threshold' => self::LOW_STOCK_THRESHOLD,  ]);
 }
 /** Nhap them hang - CONG THEM vao ton kho hien co, khong GHI DE */  public function update(): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 $id = (int) ($_POST['id'] ?? 0);
 $addQty = (int) ($_POST['add_quantity'] ?? 0);
 if ($addQty > 0) {
 Database::getInstance()
 ->prepare('UPDATE products SET stock = stock + :qty WHERE  id = :id')
 ->execute(['qty' => $addQty, 'id' => $id]);  flash('success', 'Đã nhập thêm ' . $addQty . ' sản phẩm vào  kho.');
 } else {
 flash('error', 'Số lượng nhập phải lớn hơn 0.');  }
 $this->redirect('admin/inventory');
 }
}
