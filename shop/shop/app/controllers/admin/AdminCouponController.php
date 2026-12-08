<?php
// app/controllers/admin/AdminCouponController.php
class AdminCouponController extends AdminController
{
 public function index(): void
 {
 $coupons = Coupon::all('created_at DESC');
 $this->view('admin/coupon/index', ['pageTitle' => 'Mã giảm giá',  'coupons' => $coupons]);
 }
 public function add(): void
 {
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verify_csrf($_POST['csrf_token'] ?? '');
 [$data, $errors] = $this->validateCoupon($_POST);
 if (!empty($errors)) {
 flash('error', implode('<br>', array_map('e', $errors)));  $this->view('admin/coupon/form', ['pageTitle' => 'Thêm mã  giảm giá', 'coupon' => $_POST, 'errors' => $errors]);
 return;
 }
 Coupon::insert($data);
 flash('success', 'Đã thêm mã giảm giá.');
 $this->redirect('admin/coupon');
 return;
 }
 $this->view('admin/coupon/form', ['pageTitle' => 'Thêm mã giảm
giá', 'coupon' => [], 'errors' => []]);
 }
 public function edit($id): void
 {
 $coupon = Coupon::find((int) $id);
 if (!$coupon) {
 $this->abort404();
 return;
 }
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verify_csrf($_POST['csrf_token'] ?? '');
 [$data, $errors] = $this->validateCoupon($_POST, (int) $id);
 if (!empty($errors)) {
 flash('error', implode('<br>', array_map('e', $errors)));  $this->view('admin/coupon/form', ['pageTitle' => 'Sửa mã  giảm giá', 'coupon' => $_POST + ['id' => $id], 'errors' => $errors]);  return;
 }
 Coupon::update((int) $id, $data);
 flash('success', 'Đã cập nhật mã giảm giá.');  $this->redirect('admin/coupon');
 return;
 }
 $this->view('admin/coupon/form', ['pageTitle' => 'Sửa mã giảm giá',  'coupon' => $coupon, 'errors' => []]);
 }
 /** Dung "tam ngung"/"kich hoat" thay vi xoa - giu lai lich su de con  tham chieu tu don hang sau nay */
 public function toggle(): void
 {
 verify_csrf($_POST['csrf_token'] ?? '');
 $id = (int) ($_POST['id'] ?? 0);
 $coupon = Coupon::find($id);
 if ($coupon) {
 $newStatus = $coupon['status'] === 'active' ? 'inactive' :  'active';
 Coupon::update($id, ['status' => $newStatus]);  flash('success', 'Đã đổi trạng thái mã giảm giá.');  }
 $this->redirect('admin/coupon');
 }
 private function validateCoupon(array $data, ?int $excludeId = null):  array
 {
 $errors = [];
 $code = strtoupper(trim($data['code'] ?? ''));
 if ($code === '') {
 $errors[] = 'Vui lòng nhập mã giảm giá.';
 } elseif (Coupon::codeExists($code, $excludeId)) {  $errors[] = 'Mã giảm giá đã tồn tại.';
 }
 $type = $data['type'] ?? '';
 if (!in_array($type, ['percent', 'fixed'], true)) {  $errors[] = 'Loại giảm giá không hợp lệ.';
 }
 $value = (float) ($data['value'] ?? 0);
 if ($value <= 0) {
 $errors[] = 'Giá trị giảm phải lớn hơn 0.';
 }
 if ($type === 'percent' && $value > 100) {
 $errors[] = 'Giảm theo phần trăm không được vượt quá 100%.';  }
 $minOrder = (float) ($data['min_order'] ?? 0);
 if ($minOrder < 0) {
 $errors[] = 'Đơn tối thiểu không được âm.';
 }
 $maxDiscount = ($data['max_discount'] ?? '') !== '' ? (float)  $data['max_discount'] : null;
 $startDate = $data['start_date'] ?? '';
 $endDate = $data['end_date'] ?? '';
 if ($startDate === '' || $endDate === '') {
 $errors[] = 'Vui lòng nhập đầy đủ ngày bắt đầu và kết thúc.';  } elseif ($startDate > $endDate) {
 $errors[] = 'Ngày bắt đầu phải trước hoặc bằng ngày kết thúc.';  }
 $usageLimit = (int) ($data['usage_limit'] ?? 0);
 if ($usageLimit < 0) {
 $errors[] = 'Số lượt dùng tối đa không được âm.';  }
 $clean = [
 'code' => $code,
 'type' => $type !== '' ? $type : 'percent',  'value' => $value,
 'min_order' => $minOrder,
 'max_discount' => $maxDiscount,
 'start_date' => $startDate,
 'end_date' => $endDate,
 'usage_limit' => $usageLimit,
 'status' => ($data['status'] ?? 'active') === 'inactive'  ? 'inactive' : 'active',
 ];
 return [$clean, $errors];
 }
}
