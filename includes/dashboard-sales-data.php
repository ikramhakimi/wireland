<?php

// Fixed dummy data for the 60-day sales chart; the final week matches the overview snapshot.
// Dates are relative: the last value is today (Asia/Kuala_Lumpur), so the chart never goes stale.
$sales_values = [
  1450, 1960, 2280, 2300, 2070, 1740, 1010, 1080, 1430, 1960,
  2450, 2200, 2170, 1910, 1600, 1430, 1540, 1400, 1940, 2410,
  2640, 2570, 1760, 1450, 1320, 1480, 1900, 2440, 2360, 2540,
  2440, 2140, 1840, 1220, 1420, 1880, 2410, 2830, 2970, 2290,
  1980, 1710, 1660, 1900, 1850, 2390, 2770, 2860, 2680, 2360,
  1580, 1570, 1860, 1200, 1600, 1400, 2100, 1700, 2000, 2480,
];

$sales_end   = new DateTimeImmutable('today', new DateTimeZone('Asia/Kuala_Lumpur'));
$sales_start = $sales_end->modify('-' . (count($sales_values) - 1) . ' days');
$sales_days  = [];

foreach ($sales_values as $index => $value) {
  $sales_days[] = [
    'date'  => $sales_start->modify('+' . $index . ' days')->format('Y-m-d'),
    'value' => $value,
  ];
}

return [
  'period'      => ['start' => $sales_start->format('Y-m-d'), 'end' => $sales_end->format('Y-m-d')],
  'daily_sales' => $sales_days,
];
