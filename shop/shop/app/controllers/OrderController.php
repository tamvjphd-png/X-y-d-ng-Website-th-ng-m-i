<?php
// app/controllers/OrderController.php
class OrderController extends Controller
{
 private const PER_PAGE = 10;
 public function __construct()
 {
 Auth::requireLogin();
 }
 public function history(): void
 {
 $page = max(1, (int) ($_GET['page'] ?? 1));
 $result = Order::paginateByUser(Auth::id(), $page, self::PER_PAGE);
 $this->view('order/history', [
 'pageTitle' => 'Đơn hàng của tôi',
 'result' => $result,
 ]);
 }
 public function detail($id): void
 {
 $order = Order::findWithItems((int) $id);
 // Kiem soat quyen so huu du lieu: khong phai don cua minh thi coi  nhu khong ton tai (404),
 // KHONG tiet lo rang don do co ton tai nhung thuoc ve nguoi khac.
if (!$order || (int) $order['user_id'] !== Auth::id()) {  $this->abort404();
 return;
 }
 $this->view('order/detail', [
 'pageTitle' => 'Chi tiết đơn hàng ' . $order['code'],  'order' => $order,
 'payments' => Payment::forOrder((int) $id),
 ]);
 }
 public function cancel($id): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 $order = Order::find((int) $id);
 if (!$order || (int) $order['user_id'] !== Auth::id()) {  $this->abort404();
 return;
 }
 // Khach CHI duoc huy khi don con PENDING - kiem tra RIENG, CHAT  HON tap trang thai
 // ma OrderStatusMachine cho phep (may trang thai con cho phep ca  CONFIRMED -> CANCELLED,
 // nhung do la quyen cua ADMIN khi xu ly don, khong phai quyen tu  huy cua khach).
 if ($order['status'] !== 'PENDING') {
 flash('error', 'Chỉ có thể hủy đơn khi đơn đang ở trạng thái  chờ xác nhận.');
 $this->redirect('order/detail/' . $id);
 return;
 }
 try {
 OrderService::changeStatus((int) $id, 'CANCELLED', Auth::id(),  'Khách tự hủy đơn');
 flash('success', 'Đã hủy đơn hàng. Số lượng sản phẩm đã được  hoàn lại kho.');
 } catch (Throwable $e) {
 flash('error', 'Không thể hủy đơn: ' . e($e->getMessage()));  }
 $this->redirect('order/detail/' . $id);
 }
}
