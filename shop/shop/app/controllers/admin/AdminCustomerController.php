<?php
// app/controllers/admin/AdminCustomerController.php
class AdminCustomerController extends AdminController
{
 public function index(): void
 {
 $this->view('admin/customer/index', [
 'pageTitle' => 'Quản lý khách hàng',
 'customers' => ReportService::customerStats(),  ]);
 }
 public function detail($id): void
 {
 $customer = User::find((int) $id);
 if (!$customer || $customer['role'] !== 'customer') {  flash('error', 'Khách hàng không tồn tại.');
 $this->redirect('admin/customer');
 return;
 }
 $this->view('admin/customer/detail', [
 'pageTitle' => 'Khách hàng: ' . $customer['full_name'],  'customer' => $customer,
 'orders' => ReportService::customerOrderHistory((int) $id),  ]);
 }
}
