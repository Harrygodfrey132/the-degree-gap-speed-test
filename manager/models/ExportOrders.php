<?php

class ExportOrders extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::ORDERS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'order_id' => Label::getLabel('LBL_ORDER_ID'),
            'user_full_name' => Label::getLabel('LBL_USER'),
            'order_type' => Label::getLabel('LBL_TYPE'),
            'order_item_count' => Label::getLabel('LBL_ITEMS'),
            'order_total_amount' => Label::getLabel('LBL_TOTAL'),
            'order_discount_value' => Label::getLabel('LBL_DISCOUNT'),
            'order_reward_value' => Label::getLabel('LBL_REWARDS'),
            'order_net_amount' => Label::getLabel('LBL_NET_AMOUNT'),
            'order_payment_status' => Label::getLabel('LBL_PAYMENT'),
            'order_pmethod_id' => Label::getLabel('LBL_PAY_METHOD'),
            'order_status' => Label::getLabel('LBL_STATUS'),
            'order_addedon' => Label::getLabel('LBL_DATETIME'),
        ];
        return [
            'CONCAT(learner.user_first_name," ", learner.user_last_name) AS user_full_name', 'order_status',
            'orders.order_id', 'orders.order_type', 'orders.order_item_count', 'orders.order_addedon',
            'orders.order_total_amount', 'orders.order_discount_value', 'orders.order_reward_value',
            'orders.order_net_amount', 'orders.order_payment_status', 'orders.order_pmethod_id'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        $pmethods = PaymentMethod::getPayins(true);
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'order_id' => Order::formatOrderId($row['order_id']),
                'user_full_name' => $row['user_full_name'],
                'order_type' => Order::getTypeArr($row['order_type']),
                'order_item_count' => $row['order_item_count'],
                'order_total_amount' => MyUtility::formatMoney($row['order_total_amount']),
                'order_discount_value' => MyUtility::formatMoney($row['order_discount_value']),
                'order_reward_value' => MyUtility::formatMoney($row['order_reward_value']),
                'order_net_amount' => MyUtility::formatMoney($row['order_net_amount']),
                'order_payment_status' => Order::getPaymentArr($row['order_payment_status']),
                'order_pmethod_id' => $pmethods[$row['order_pmethod_id']] ?? 'NA',
                'order_status' => Order::getStatusArr($row['order_status']),
                'order_addedon' => MyDate::formatDate($row['order_addedon']),
            ]);
            $count++;
        }
        return $count;
    }

    public static function formatFilter(array $filters): array
    {
        $row = [];
        foreach ($filters as $key => $value) {
            switch ($key) {
                case 'order_type':
                    $filters[$key] = Order::getTypeArr($value);
                    break;
                case 'order_payment_status':
                    $filters[$key] = Order::getPaymentArr($value);
                    break;
                case 'order_status':
                    $filters[$key] = Order::getStatusArr($value);
                    break;
                case 'date_from':
                case 'date_to':
                    $filters[$key] = MyDate::formatDate($value);
            }
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
