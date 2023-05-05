<?php

class ExportBlogPosts extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::BLOG_POSTS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'post_title' => Label::getLabel('LBL_Post_Title'),
            'categories' => Label::getLabel('LBL_Category'),
            'post_published' => Label::getLabel('LBL_Post_Status'),
            'post_published_on' => Label::getLabel('LBL_Published_Date'),
        ];
        return [
            'IFNULL(post_title,post_identifier) post_title',
            'GROUP_CONCAT(IFNULL(bpcategory_name , bpcategory_identifier)) categories',
            'post_published', 'post_published_on',
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'post_title' => $row['post_title'],
                'categories' => $row['categories'],
                'post_published' => BlogPost::getStatuses($row['post_published']),
                'post_published_on' => MyDate::formatDate($row['post_published_on']),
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
                case 'post_published':
                    $filters[$key] = BlogPost::getStatuses($value);
            }
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
