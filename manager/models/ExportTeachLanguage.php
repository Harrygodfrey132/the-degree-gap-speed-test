<?php

class ExportTeachLanguage extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::TEACH_LANGUAGE;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'tlang_identifier' => Label::getLabel('LBL_IDENTIFIER'),
            'tlang_name' => Label::getLabel('LBL_TEACH_LANGUAGE')
        ];
        if (FatApp::getConfig('CONF_MANAGE_PRICES')) {
            $this->headers['tlang_hourly_price'] = Label::getLabel('LBL_HOURLY_PRICE');
        } else {
            $this->headers['tlang_min_price'] = Label::getLabel('LBL_MIN_PRICE');
            $this->headers['tlang_max_price'] = Label::getLabel('LBL_MAX_PRICE');
        }
        $this->headers['tlang_active'] = Label::getLabel('LBL_STATUS');
        return ['tlang_identifier', 'tlang_name', 'tlang_min_price', 'tlang_max_price', 'tlang_hourly_price', 'tlang_active'];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            $record = [
                'tlang_identifier' => $row['tlang_identifier'],
                'tlang_name' => $row['tlang_name'],
            ];
            if (FatApp::getConfig('CONF_MANAGE_PRICES')) {
                $record['tlang_hourly_price'] = MyUtility::formatMoney($row['tlang_hourly_price']);
            } else {
                $record['tlang_min_price'] = MyUtility::formatMoney($row['tlang_min_price']);
                $record['tlang_max_price'] = MyUtility::formatMoney($row['tlang_max_price']);
            }
            $record['tlang_active'] = AppConstant::getActiveArr($row['tlang_active']);
            fputcsv($fh, $record);
            $count++;
        }
        return $count;
    }

    public static function formatFilter(array $filters): array
    {
        return [];
    }

}
