<?php

// First-pass mock data for the business-owner overview. Replace with reporting data at integration.
// All period metrics cover the same seven-day window.
// Product sales total RM 12,480 across 60 units. The 42 purchases represent 42 unique eligible clients.
// The window is the last seven days of includes/dashboard-sales-data.php, ending today.
$overview_sales = array_slice((require __DIR__ . '/dashboard-sales-data.php')['daily_sales'], -7);

return [
  'period'      => [
    'start' => $overview_sales[0]['date'],
    'end'   => $overview_sales[count($overview_sales) - 1]['date'],
  ],
  'daily_sales' => $overview_sales,
  'summary_cards' => [
    [
      'label'            => 'Sales',
      'value'            => 'RM 12,480',
      'driver'           => [
        'label'       => 'Largest product contribution',
        'name'        => 'Growth serum',
        'value'       => 'RM 4,320',
        'share'       => '34.6%',
        'description' => '34.6% of sales · 18 units sold',
        'remainder'   => 'Other products · 65.4%',
      ],
      'comparison'       => '+18%',
      'comparison_label' => '18% higher',
      'description'      => 'Paid order value before refunds.',
      'action'           => 'View sales',
      'href'             => '#',
      'details'          => [
        ['label' => 'Successful orders', 'value' => '42'],
        ['label' => 'Average order value', 'value' => 'RM 297.14'],
      ],
    ],
    [
      'label'            => 'Assessments',
      'value'            => '128',
      'driver'           => [
        'label'       => 'Assessment completion',
        'name'        => 'Completed quizzes',
        'value'       => '128 of 160',
        'share'       => '80%',
        'description' => '80% of started assessments completed',
        'remainder'   => 'Not completed · 32 (20%)',
      ],
      'comparison'       => '+18%',
      'comparison_label' => '18% more',
      'description'      => 'Quizzes completed during this period.',
      'action'           => 'View assessments',
      'href'             => '#',
      'details'          => [
        ['label' => 'Started', 'value' => '160'],
        ['label' => 'Completion rate', 'value' => '80%'],
      ],
    ],
    [
      'label'            => 'Orders',
      'value'            => '42',
      'driver'           => [
        'label'       => 'Buyer mix',
        'name'        => 'First-time buyers',
        'value'       => '30 of 42',
        'share'       => '71.4%',
        'description' => '71.4% of buyers are new',
        'remainder'   => 'Returning buyers · 12 (28.6%)',
      ],
      'comparison'       => '-12%',
      'comparison_label' => '12% fewer',
      'description'      => 'Orders with a successful payment.',
      'action'           => 'View orders',
      'href'             => '#',
      'details'          => [
        ['label' => 'Units sold', 'value' => '60'],
        ['label' => 'New / returning buyers', 'value' => '30 / 12'],
      ],
    ],
    [
      'label'            => 'Visitors',
      'value'            => '2,840',
      'driver'           => [
        'label'       => 'Visitor mix',
        'name'        => 'New visitors',
        'value'       => '2,120',
        'share'       => '74.6%',
        'description' => '74.6% of visitors are new',
        'remainder'   => 'Returning visitors · 720 (25.4%)',
      ],
      'comparison'       => '-9%',
      'comparison_label' => '9% fewer',
      'description'      => 'Unique visitors to your website.',
      'action'           => 'View visitors',
      'href'             => '#',
      'details'          => [
        ['label' => 'New', 'value' => '2,120'],
        ['label' => 'Returning', 'value' => '720'],
      ],
    ],
    [
      'label'            => 'Sessions',
      'value'            => '3,260',
      'driver'           => [
        'label'       => 'Largest traffic source',
        'name'        => 'Organic search',
        'value'       => '1,434',
        'share'       => '44%',
        'description' => '44% of sessions came from organic search',
        'remainder'   => 'Other sources · 1,826 (56%)',
      ],
      'comparison'       => '+11%',
      'comparison_label' => '11% more',
      'description'      => 'Visits, including repeat visits.',
      'action'           => 'View sessions',
      'href'             => '#',
      'details'          => [
        ['label' => 'Sessions per visitor', 'value' => '1.15'],
        ['label' => 'Previous 7 days', 'value' => '2,937'],
      ],
    ],
    [
      'label'            => 'Page views',
      'value'            => '8,920',
      'driver'           => [
        'label'       => 'Most viewed page',
        'name'        => 'Homepage',
        'value'       => '1,850',
        'share'       => '20.7%',
        'description' => '20.7% of page views were on the homepage',
        'remainder'   => 'Other pages · 7,070 (79.3%)',
      ],
      'comparison'       => '+14%',
      'comparison_label' => '14% more',
      'description'      => 'Pages viewed, including repeat views.',
      'action'           => 'View page analytics',
      'href'             => '#',
      'details'          => [
        ['label' => 'Views per session', 'value' => '2.74'],
        ['label' => 'Previous 7 days', 'value' => '7,825'],
      ],
    ],
  ],
  'pages' => [
    ['name' => 'Homepage', 'path' => '/', 'views' => '1,850', 'visitors' => '1,420', 'change' => '+12%'],
    ['name' => 'Growth serum', 'path' => '/products/growth-serum', 'views' => '1,680', 'visitors' => '1,180', 'change' => '+24%'],
    ['name' => 'Hair assessment', 'path' => '/assessment', 'views' => '1,420', 'visitors' => '980', 'change' => '+18%'],
    ['name' => 'Scalp essentials', 'path' => '/products/scalp-essentials', 'views' => '1,360', 'visitors' => '910', 'change' => '+16%'],
    ['name' => 'Daily shampoo', 'path' => '/products/daily-shampoo', 'views' => '980', 'visitors' => '740', 'change' => '-6%'],
  ],
  'products' => [
    ['name' => 'Growth serum', 'image' => 'mockup-bottle-01.webp', 'views' => '1,680', 'change' => '+24%', 'units' => 18, 'sales' => 'RM 4,320', 'revenue' => 4320],
    ['name' => 'Scalp essentials', 'image' => 'mockup-bottle-02.webp', 'views' => '1,360', 'change' => '+16%', 'units' => 14, 'sales' => 'RM 2,520', 'revenue' => 2520],
    ['name' => 'Daily shampoo', 'image' => 'mockup-bottle-01.webp', 'views' => '980', 'change' => '-6%', 'units' => 12, 'sales' => 'RM 1,440', 'revenue' => 1440],
    ['name' => 'Growth bundle', 'image' => 'mockup-bottle-02.webp', 'views' => '760', 'change' => '+9%', 'units' => 10, 'sales' => 'RM 3,600', 'revenue' => 3600],
    ['name' => 'Daily conditioner', 'image' => 'mockup-bottle-01.webp', 'views' => '620', 'change' => '-4%', 'units' => 6, 'sales' => 'RM 600', 'revenue' => 600],
  ],
  'sources' => [
    ['label' => 'Organic search', 'sessions' => 1434, 'share' => '44%'],
    ['label' => 'Direct', 'sessions' => 815, 'share' => '25%'],
    ['label' => 'Social', 'sessions' => 652, 'share' => '20%'],
    ['label' => 'Referral', 'sessions' => 359, 'share' => '11%'],
  ],
  'journey' => [
    ['label' => 'Website visitors', 'value' => 2840],
    ['label' => 'Assessment started', 'value' => 160],
    ['label' => 'Quiz completed', 'value' => 128],
    ['label' => 'Doctor reviewed', 'value' => 104],
    ['label' => 'Eligible to purchase', 'value' => 84],
    ['label' => 'Purchased', 'value' => 42],
  ],
];
