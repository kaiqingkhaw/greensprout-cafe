<?php
require_once __DIR__ . '/../app/order-workflow.php';
$expected = ['pending'=>['preparing','cancelled'], 'preparing'=>['ready','cancelled'],
    'ready'=>['completed','cancelled'], 'completed'=>[], 'cancelled'=>[]];
$count = 0;
foreach ($expected as $from => $allowed) {
    foreach (array_keys($expected) as $to) {
        if (order_transition_allowed($from, $to) !== in_array($to, $allowed, true)) {
            throw new RuntimeException("Unexpected transition: $from to $to");
        }
        $count++;
    }
}
if (order_transition_allowed('invalid','preparing')) throw new RuntimeException('Unknown status accepted');
if (order_history(['status_history'=>null]) !== []) throw new RuntimeException('Legacy history handling');
echo "PASS: $count status transitions, invalid states and legacy history.\n";
