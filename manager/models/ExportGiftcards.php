<?php

class ExportGiftcards extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::GIFTCARDS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'order_id' => Label::getLabel('LBL_Order_ID'),
            'user_full_name' => Label::getLabel('LBL_user_name'),
            'order_total_amount' => Label::getLabel('LBL_Total'),
            'ordgift_status' => Label::getLabel('LBL_STATUS'),
            'order_payment_status' => Label::getLabel('LBL_PAYMENT'),
            'order_pmethod_id' => Label::getLabel('LBL_PAY_METHOD'),
            'order_addedon' => Label::getLabel('LBL_DATETIME'),
        ];
        return [
            'CONCAT(user_first_name, " ", user_last_name) AS user_full_name',
            'order_id', 'order_total_amount', 'ordgift_status',
            'order_pmethod_id', 'order_payment_status', 'order_addedon'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        $payins = PaymentMethod::getPayins();
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'order_id' => Order::formatOrderId($row['order_id']),
                'user_full_name' => $row['user_full_name'],
                'order_total_amount' => MyUtility::formatMoney($row['order_total_amount']),
                'ordgift_status' => Giftcard::getStatuses($row['ordgift_status']),
                'order_payment_status' => Order::getPaymentArr($row['order_payment_status']),
                'order_pmethod_id' => $payins[$row['order_pmethod_id']] ?? 'NA',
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
                case 'order_payment_status':
                    $filters[$key] = Order::getPaymentArr($value);
                    break;
                case 'giftcard_status':
                    $filters[$key] = Giftcard::getStatuses($value);
                    break;
                case 'date_from':
                case 'date_to':
                    $filters[$key] = MyDate::formatDate($value, 'Y-m-d');
            }
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
