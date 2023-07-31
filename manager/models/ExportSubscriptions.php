<?php

class ExportSubscriptions extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::SUBSCRIPTIONS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'ordsub_id' => Label::getLabel('LBL_SUB_ID'),
            'order_id' => Label::getLabel('LBL_ORDER_ID'),
            'ordsub_startdate' => Label::getLabel('LBL_START_DATE'),
            'ordsub_enddate' => Label::getLabel('LBL_END_DATE'),
            'learner_name' => Label::getLabel('LBL_LEARNER'),
            'teacher_name' => Label::getLabel('LBL_TEACHER'),
            'order_total_amount' => Label::getLabel('LBL_AMOUNT'),
            'order_discount_value' => Label::getLabel('LBL_DISCOUNT'),
            'order_reward_value' => Label::getLabel('LBL_REWARDS'),
            'order_net_amount' => Label::getLabel('LBL_NET_TOTAL'),
            'order_payment_status' => Label::getLabel('LBL_PAYMENT'),
            'order_addedon' => Label::getLabel('LBL_DATETIME'),
            'ordsub_status' => Label::getLabel('LBL_STATUS'),
        ];
        return [
            'CONCAT(learner.user_first_name, " ", learner.user_last_name) AS learner_name',
            'CONCAT(teacher.user_first_name, " ", teacher.user_last_name) AS teacher_name',
            'ordsub_id', 'ordsub_startdate', 'ordsub_enddate', 'order_discount_value',
            'order_id', 'order_total_amount', 'order_net_amount', 'ordsub_status',
            'order_reward_value', 'order_payment_status', 'order_addedon'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'ordsub_id' => $row['ordsub_id'],
                'order_id' => Order::formatOrderId($row['order_id']),
                'ordsub_startdate' => MyDate::formatDate($row['ordsub_startdate'], 'Y-m-d'),
                'ordsub_enddate' => MyDate::formatDate($row['ordsub_enddate'], 'Y-m-d'),
                'learner_name' => $row['learner_name'],
                'teacher_name' => $row['teacher_name'],
                'order_total_amount' => MyUtility::formatMoney($row['order_total_amount']),
                'order_discount_value' => MyUtility::formatMoney($row['order_discount_value']),
                'order_reward_value' => MyUtility::formatMoney($row['order_reward_value']),
                'order_net_amount' => MyUtility::formatMoney($row['order_net_amount']),
                'order_payment_status' => Order::getPaymentArr($row['order_payment_status']),
                'order_addedon' => MyDate::formatDate($row['order_addedon']),
                'ordsub_status' => Subscription::getStatuses($row['ordsub_status']),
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
                case 'ordles_status':
                    $filters[$key] = Lesson::getStatuses($value);
                    break;
                case 'order_addedon_from':
                case 'order_addedon_to':
                    $filters[$key] = MyDate::formatDate($value, 'Y-m-d');
            }
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
