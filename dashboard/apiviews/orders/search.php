<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
foreach ($orders as &$order) {
    $order['order_format_id'] =  Order::formatOrderId($order['order_id']);
    $order['order_type_text'] = Order::getTypeArr($order['order_type']);
    $order['order_addedon'] = $myDate->convertToLocal(date('M d, Y', strtotime(MyDate::formatDate($order['order_addedon']))));
    $order['order_status_text'] = Order::getStatusArr($order['order_status']);
    $order['order_payment_status'] = Order::getPaymentArr($order['order_payment_status']);
    $order['order_total_amount'] = MyUtility::formatMoney($order['order_total_amount']);
    $order['order_discount_value'] = MyUtility::formatMoney($order['order_discount_value']);
    $order['order_net_amount'] = MyUtility::formatMoney($order['order_net_amount']);
    unset($order['learner_email']);
}
MyUtility::dieJsonSuccess([
    'msg' => Label::getLabel('API_ORDER_LISTING'),
    'orders' => $orders,
    'recordCount' => $recordCount,
    'pageCount' => ceil($recordCount / $post['pagesize']),
]);
