<?php

class ExportFaqCategories extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::FAQ_CATEGORIES;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'faqcat_identifier' => Label::getLabel('LBL_Identifier'),
            'faqcat_name' => Label::getLabel('LBL_Category_name'),
            'faqcat_active' => Label::getLabel('LBL_STATUS'),
        ];
        return [
            'IFNULL(faqcat_name, faqcat_identifier) as faqcat_name',
            'faqcat_identifier', 'faqcat_active'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'faqcat_identifier' => $row['faqcat_identifier'],
                'faqcat_name' => $row['faqcat_name'],
                'faqcat_active' => AppConstant::getActiveArr($row['faqcat_active']),
            ]);
            $count++;
        }
        return $count;
    }

    public static function formatFilter(array $filters): array
    {
        return [];
    }

}
