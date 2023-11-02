<?php

class ExportMetaTags extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::META_TAGS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'type_title' => Label::getLabel('LBL_TITLE'),
            'meta_identifier' => Label::getLabel('LBL_META_IDENTIFIER'),
            'meta_title' => Label::getLabel('LBL_META_TITLE'),
            'meta_keywords' => Label::getLabel('LBL_META_KEYWORDS'),
            'meta_description' => Label::getLabel('LBL_META_DESCRIPTION'),
            'meta_other_meta_tags' => Label::getLabel('LBL_META_OTHER_TAGS'),
            'meta_og_title' => Label::getLabel('LBL_OG_TITLE'),
            'meta_og_url' => Label::getLabel('LBL_OG_LINK'),
            'meta_og_description' => Label::getLabel('LBL_OG_DESCRIPTION'),
        ];
        $fields = [
            'meta_identifier', 'meta_title', 'meta_keywords', 'meta_description',
            'meta_other_meta_tags', 'meta_og_title', 'meta_og_url', 'meta_og_description'
        ];
        if ($this->filters['metaType'] == MetaTag::META_GROUP_DEFAULT) {
            unset($this->headers['type_title']);
        } else {
            if ($this->filters['metaType'] == MetaTag::META_GROUP_OTHER) {
                $this->headers['type_title'] = Label::getLabel('LBL_SLUG');
            }
            
            $titleField = $this->getTitleField($this->filters['metaType']);
            array_unshift($fields, $titleField);
            
        }
        return $fields;
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, $row);
            $count++;
        }
        return $count;
    }

    private function getTitleField(int $type)
    {
        $arr = [
            MetaTag::META_GROUP_DEFAULT => 'IFNULL(meta_title, meta_identifier) as title_type',
            MetaTag::META_GROUP_OTHER => 'CONCAT(meta_controller, "/", meta_action) as slug',
            MetaTag::META_GROUP_TEACHER => 'CONCAT(u.user_first_name, " ", u.user_last_name) as title_type',
            MetaTag::META_GROUP_GRP_CLASS => 'gcls.grpcls_title as title_type',
            MetaTag::META_GROUP_CMS_PAGE => 'IFNULL(cpage_title, cpage_identifier) as title_type',
            MetaTag::META_GROUP_BLOG_CATEGORY => 'IFNULL(bpcategory_name, bpcategory_identifier) as title_type',
            MetaTag::META_GROUP_BLOG_POST => 'IFNULL(post_title, post_identifier) as title_type',
            MetaTag::META_GROUP_COURSE => 'course_title as title_type',
        ];
        return $arr[$type];
    }

}
