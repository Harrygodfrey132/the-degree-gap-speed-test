<?php

class ExportSalesReport extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::SALES_REPORT;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'slstat_date' => Label::getLabel('LBL_DATE'),
            'slstat_total_sales' => Label::getLabel('LBL_GROSS_SALES'),
            'slstat_discount' => Label::getLabel('LBL_DISCOUNT'),
            'slstat_credit_discount' => Label::getLabel('LBL_REWARDS'),
            'slstat_net_sales' => Label::getLabel('LBL_NET_SALES'),
        ];
        return [
            'slstat_date',
            '(IFNULL(slstat_les_sales,0) + IFNULL(slstat_cls_sales,0) + IFNULL(slstat_les_discount,0) '
            . ' + IFNULL(slstat_cls_discount,0)) AS slstat_total_sales',
            '(IFNULL(slstat_les_discount,0) + IFNULL(slstat_cls_discount,0)) AS slstat_discount',
            '(IFNULL(slstat_les_credit_discount,0) + IFNULL(slstat_cls_credit_discount,0)) AS slstat_credit_discount',
            '(IFNULL(slstat_les_sales,0) + IFNULL(slstat_cls_sales,0)) AS slstat_net_sales',
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'slstat_date' => MyDate::formatDate($row['slstat_date'], 'Y-m-d'),
                'slstat_total_sales' => MyUtility::formatMoney($row['slstat_total_sales']),
                'slstat_discount' => MyUtility::formatMoney($row['slstat_discount']),
                'slstat_credit_discount' => MyUtility::formatMoney($row['slstat_credit_discount']),
                'slstat_net_sales' => MyUtility::formatMoney($row['slstat_net_sales']),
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
                case 'slstat_date_from':
                case 'slstat_date_to':
                    $filters[$key] = MyDate::formatDate($value, 'Y-m-d');
            }
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
