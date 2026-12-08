<div class="table-responsive">
 <table class="table bg-white align-middle">
 <thead>
 <tr>
 <th>Khách hàng</th><th>Email</th><th>Ngày tham gia</th>  <th>Tổng số đơn</th><th>Tổng chi tiêu (đơn đã
giao)</th><th></th>
 </tr>
 </thead>
 <tbody>
 <?php foreach ($customers as $c): ?>
 <tr>
 <td><?= e($c['full_name']) ?></td>
 <td><?= e($c['email']) ?></td>
 <td><?= e(date('d/m/Y', strtotime($c['created_at'])))  ?></td>
 <td><?= (int) $c['order_count'] ?></td>
 <td class="text-danger fw-bold"><?=
format_vnd($c['total_spent']) ?></td>
 <td><a href="<?= e(base_url('admin/customer/detail/' .  $c['id'])) ?>" class="btn btn-sm btn-outline-primary">Xem</a></td>  </tr>
 <?php endforeach; ?>
 <?php if (empty($customers)): ?>
 <tr><td colspan="6" class="text-center text-muted py-4">Chưa có  khách hàng nào.</td></tr>
 <?php endif; ?>
 </tbody>
 </table>
</div>
