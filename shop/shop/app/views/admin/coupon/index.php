<a href="<?= e(base_url('admin/coupon/add')) ?>" class="btn btn-primary  btn-sm mb-3">+ Thêm mã giảm giá</a>
<div class="table-responsive">
 <table class="table table-bordered bg-white align-middle">  <thead class="table-light">
 <tr>
 <th>Mã</th><th>Loại</th><th>Giá trị</th><th>Đơn tối thiểu</th>  <th>Hiệu lực</th><th>Đã dùng / Giới hạn</th><th>Trạng  thái</th><th style="width:170px;">Thao tác</th>
 </tr>
 </thead>
 <tbody>
 <?php foreach ($coupons as $cp): ?>
 <tr>
 <td><strong><?= e($cp['code']) ?></strong></td>  <td><?= $cp['type'] === 'percent' ? 'Phần trăm' : 'Số tiền  cố định' ?></td>
 <td>
 <?= $cp['type'] === 'percent' ? (int) $cp['value'] .  '%' : format_vnd($cp['value']) ?>
 <?php if ($cp['type'] === 'percent' &&  $cp['max_discount']): ?>
 <br><span class="text-muted small">(tối đa <?=  format_vnd($cp['max_discount']) ?>)</span>
 <?php endif; ?>
 </td>
 <td><?= format_vnd($cp['min_order']) ?></td>  <td><?= e(date('d/m/Y', strtotime($cp['start_date']))) ?> - <?= e(date('d/m/Y', strtotime($cp['end_date']))) ?></td>
 <td><?= (int) $cp['used_count'] ?> / <?= (int)  $cp['usage_limit'] > 0 ? (int) $cp['usage_limit'] : '∞' ?></td>  <td>
 <?php if ($cp['status'] === 'active'): ?>  <span class="badge bg-success">Đang hoạt  động</span>
 <?php else: ?>
 <span class="badge bg-secondary">Tạm ngưng</span>  <?php endif; ?>
 </td>
 <td>
 <a href="<?= e(base_url('admin/coupon/edit/' .  $cp['id'])) ?>" class="btn btn-sm btn-outline-primary">Sửa</a>  <form method="POST" action="<?=
e(base_url('admin/coupon/toggle')) ?>" class="d-inline">
 <?= csrf_field() ?>
 <input type="hidden" name="id" value="<?= (int)  $cp['id'] ?>">
 <button class="btn btn-sm btn-outline-secondary">  <?= $cp['status'] === 'active' ? 'Tạm ngưng' :  'Kích hoạt' ?>
 </button>
 </form>
 </td>
 </tr>
 <?php endforeach; ?>
 </tbody>
 </table>
</div>
