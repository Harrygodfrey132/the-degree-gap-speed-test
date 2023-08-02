<?php

class ExportBlogPostCategories extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::BLOG_CATEGORIES;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'bpcategory_name' => Label::getLabel('LBL_Category_Name'),
            'child_count' => Label::getLabel('LBL_Subcategories'),
            'bpcategory_featured' => Label::getLabel('LBL_Featured'),
            'bpcategory_active' => Label::getLabel('LBL_Status'),
        ];
        return [
            'IFNULL(bpc_l.bpcategory_name, bpc.bpcategory_identifier) AS bpcategory_name',
            'bpc.bpcategory_featured', 'COUNT(s.bpcategory_id) as child_count', 'bpc.bpcategory_active'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'bpcategory_name' => $row['bpcategory_name'],
                'child_count' => $row['child_count'],
                'bpcategory_featured' => $row['bpcategory_featured'],
                'bpcategory_active' => AppConstant::getActiveArr($row['bpcategory_active']),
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
