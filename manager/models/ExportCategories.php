<?php

class ExportCategories extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::CATEGORIES;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'cate_identifier' => Label::getLabel('LBL_IDENTIFIER'),
            'cate_name' => Label::getLabel('LBL_NAME'),
            'cate_subcategories' => Label::getLabel('LBL_SUB_CATEGORIES'),
            'cate_records' => Label::getLabel('LBL_COURSES'),
            'cate_featured' => Label::getLabel('LBL_FEATURED'),
            'cate_updated' => Label::getLabel('LBL_UPDATED'),
            'cate_status' => Label::getLabel('LBL_STATUS'),
        ];
        if ($this->filters['parent_id']) {
            $this->headers = [
                'cate_identifier' => Label::getLabel('LBL_IDENTIFIER'),
                'cate_name' => Label::getLabel('LBL_NAME'),
                'cate_records' => Label::getLabel('LBL_COURSES'),
                'cate_updated' => Label::getLabel('LBL_UPDATED'),
                'cate_status' => Label::getLabel('LBL_STATUS'),
            ];
        }
        return [
            'cate_identifier', 'cate_name', 'cate_subcategories',
            'cate_records', 'cate_featured', 'cate_updated', 'cate_status'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            $data = [
                'cate_identifier' => $row['cate_identifier'],
                'cate_name' => $row['cate_name'],
                'cate_subcategories' => $row['cate_subcategories'],
                'cate_records' => $row['cate_records'],
                'cate_featured' => AppConstant::getYesNoArr($row['cate_featured']),
                'cate_updated' => MyDate::formatDate($row['cate_updated']),
                'cate_status' => AppConstant::getActiveArr($row['cate_status']),
            ];
            if ($this->filters['parent_id']) {
                $data = [
                    'cate_identifier' => $row['cate_identifier'],
                    'cate_name' => $row['cate_name'],
                    'cate_records' => $row['cate_records'],
                    'cate_updated' => MyDate::formatDate($row['cate_updated']),
                    'cate_status' => AppConstant::getActiveArr($row['cate_status']),
                ];
            }
            fputcsv($fh, $data);
            $count++;
        }
        return $count;
    }
}
