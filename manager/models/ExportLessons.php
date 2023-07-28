<?php

class ExportLessons extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::LESSONS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'ordles_id' => Label::getLabel('LBL_LESSON_ID'),
            'order_id' => Label::getLabel('LBL_ORDER_ID'),
            'learner_name' => Label::getLabel('LBL_LEARNER'),
            'teacher_name' => Label::getLabel('LBL_TEACHER'),
            'ordles_tlang_id' => Label::getLabel('LBL_LANGUAGE'),
            'ordles_amount' => Label::getLabel('LBL_TOTAL'),
            'ordles_discount' => Label::getLabel('LBL_DISCOUNT'),
            'ordles_reward_discount' => Label::getLabel('LBL_REWARDS'),
            'ordles_net_amount' => Label::getLabel('LBL_NET_TOTAL'),
            'order_payment_status' => Label::getLabel('LBL_PAYMENT'),
            'order_pmethod_id' => Label::getLabel('LBL_PAY_METHOD'),
            'ordles_status' => Label::getLabel('LBL_STATUS'),
            'order_addedon' => Label::getLabel('LBL_DATETIME'),
        ];
        return [
            'CONCAT(learner.user_first_name, " ", learner.user_last_name) AS learner_name',
            'CONCAT(teacher.user_first_name, " ", teacher.user_last_name) AS teacher_name',
            '(ordles_amount - ordles_discount - ordles_reward_discount) AS ordles_net_amount',
            'ordles_amount', 'ordles_discount', 'ordles_reward_discount', 'order_id',
            'ordles_id', 'ordles_tlang_id', 'order_payment_status', 'ordles_status',
            'order_pmethod_id', 'order_addedon'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        $payins = PaymentMethod::getPayins();
        $tlangs = TeachLanguage::getAllLangs($this->langId);
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'ordles_id' => $row['ordles_id'],
                'order_id' => Order::formatOrderId($row['order_id']),
                'learner_name' => $row['learner_name'],
                'teacher_name' => $row['teacher_name'],
                'ordles_tlang_id' => $tlangs[$row['ordles_tlang_id']] ?? Label::getLabel('LBL_FREE_TRAIL'),
                'ordles_amount' => MyUtility::formatMoney($row['ordles_amount']),
                'ordles_discount' => MyUtility::formatMoney($row['ordles_discount']),
                'ordles_reward_discount' => MyUtility::formatMoney($row['ordles_reward_discount']),
                'ordles_net_amount' => MyUtility::formatMoney($row['ordles_net_amount']),
                'order_payment_status' => Order::getPaymentArr($row['order_payment_status']),
                'order_pmethod_id' => $payins[$row['order_pmethod_id']] ?? 'NA',
                'ordles_status' => Lesson::getStatuses($row['ordles_status']),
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
