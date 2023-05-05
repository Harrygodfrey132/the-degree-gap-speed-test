<?php

class ExportFaq extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::FAQS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'faq_title' => Label::getLabel('LBL_Faq_Title'),
            'faqcat_name' => Label::getLabel('LBL_Category'),
            'faq_active' => Label::getLabel('LBL_Status'),
        ];
        return [
            'faq_id', 'faq_active', 'IFNULL(faq_title, faq_identifier) as faq_title',
            'IFNULL(faqcatlang.faqcat_name, faqcat.faqcat_identifier) as faqcat_name'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'faq_title' => $row['faq_title'],
                'faqcat_name' => $row['faqcat_name'],
                'faq_active' => AppConstant::getActiveArr($row['faq_active']),
            ]);
            $count++;
        }
        return $count;
    }

    public static function formatFilter(array $filters): array
    {
        $row = [];
        foreach ($filters as $key => $value) {
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
