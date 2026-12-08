<?php
// app/controllers/ReviewController.php
class ReviewController extends Controller
{
 public function __construct()
 {
 Auth::requireLogin();
 }
 public function store(): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 $productId = (int) ($_POST['product_id'] ?? 0);
 $rating = (int) ($_POST['rating'] ?? 0);
 $comment = trim((string) ($_POST['comment'] ?? ''));
 $product = Product::find($productId);
 if (!$product) {
 $this->abort404();
 return;
 }
 if ($rating < 1 || $rating > 5) {
 flash('error', 'Vui lòng chọn số sao từ 1 đến 5.');  $this->redirect('product/detail/' . $productId);  return;
 }
 if (!Review::canReview(Auth::id(), $productId)) {  flash('error', 'Bạn chỉ có thể đánh giá sản phẩm đã mua và đã  nhận hàng, mỗi sản phẩm một lần.');
 $this->redirect('product/detail/' . $productId);  return;
 }
 try {
 Review::insert([
 'user_id' => Auth::id(),
 'product_id' => $productId,
 'rating' => $rating,
 'comment' => $comment !== '' ? $comment : null,  ]);
 } catch (PDOException $e) {
 // SQLSTATE 23000 = vi pham UNIQUE(user_id, product_id) - cung  ky thuat da hoc o
 // Buoi 9 (PaymentService): de CSDL la nguoi gac cong cuoi  cung, khong chi tin
 // kiem tra Review::canReview() o tren (truong hop hiem: gui  form hai tab gan nhu
 // dong thoi, ca hai deu "lot" qua kiem tra truoc khi dong nao  kip ghi xong).
 if ($e->getCode() === '23000') {
 flash('error', 'Bạn đã đánh giá sản phẩm này trước đó.');  $this->redirect('product/detail/' . $productId);  return;
 }
 throw $e;
 }
 flash('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');  $this->redirect('product/detail/' . $productId);
 }
}
