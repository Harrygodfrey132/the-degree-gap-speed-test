<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
foreach ($orders as &$order) {
    $order['formattedOrderId'] = Order::formatOrderId($order['order_id']);
    $order['order_date'] = $myDate->convertToLocal(date('M d, Y', strtotime($order['order_addedon'])));
    $order['order_total_amount'] = MyUtility::formatMoney($order['order_total_amount']);
    $order['ordgift_status'] = Giftcard::getStatuses($order['ordgift_status']);
}
MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_GIFT_CARDS_LISTING'),
    'giftcards' => $orders,
    'recordCount' => $recordCount,
    'pageCount' => ceil($recordCount / $post['pagesize']),
]);
