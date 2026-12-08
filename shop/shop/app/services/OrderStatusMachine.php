<?php
// app/services/OrderStatusMachine.php
// TAP TRUNG DUY NHAT bang chuyen trang thai hop le cua don hang. Ca phia  khach (huy don)
// lan phia admin (doi trang thai) DEU phai hoi qua can(), KHONG tu viet
// if/else rai rac
// kiem tra trang thai o cac controller khac nhau.
class OrderStatusMachine
{
 public const TRANSITIONS = [
 'PENDING' => ['CONFIRMED', 'CANCELLED'],
 'CONFIRMED' => ['SHIPPING', 'CANCELLED'],
 'SHIPPING' => ['DELIVERED'],
 'DELIVERED' => [],
 'CANCELLED' => [],
 ];
 /** Nhan trang thai HIEN TAI va trang thai MUON CHUYEN TOI, tra ve co  hop le khong */
 public static function can(string $from, string $to): bool  {
 return in_array($to, self::TRANSITIONS[$from] ?? [], true);  }
 /** Danh sach trang thai KE TIEP hop le tu 1 trang thai - dung de ve  nut bam tren giao dien */
 public static function nextStates(string $from): array
 {
 return self::TRANSITIONS[$from] ?? [];
 }
}
