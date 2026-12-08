<?php
// app/controllers/admin/AdminReportController.php
class AdminReportController extends AdminController
{
 public function dashboard(): void
 {
 $from = date('Y-m-d', strtotime('-13 days'));
 $to = date('Y-m-d');
 $this->view('admin/report/dashboard', [
 'pageTitle' => 'Báo cáo & thống kê',
 'revenueByDay' => ReportService::revenueByDay($from, $to),  'ordersByStatus' => ReportService::ordersByStatus(),  'topProducts' => ReportService::topSellingProducts(5),  'lowStock' => ReportService::lowStockProducts(5),  ]);
 }
 public function imageAudit(): void
 {
 $this->view('admin/report/imageAudit', [
 'pageTitle' => 'Rà soát ảnh sản phẩm',
 'audit' => ReportService::imageAudit(),
 ]);
 }
}
