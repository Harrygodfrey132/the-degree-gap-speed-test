<?php

class ExportExports extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::EXPORTS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'export_id' => Label::getLabel('LBL_ID'),
            'export_type' => Label::getLabel('LBL_TYPE'),
            'export_filters' => Label::getLabel('LBL_FILTERS'),
            'export_records' => Label::getLabel('LBL_RECORDS'),
            'export_created' => Label::getLabel('LBL_SCHEDULED'),
            'export_started' => Label::getLabel('LBL_STARTED'),
            'export_finished' => Label::getLabel('LBL_COMPLETED'),
            'export_download' => Label::getLabel('LBL_DOWNLOADED'),
            'export_status' => Label::getLabel('LBL_STATUS'),
        ];
        return [];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'export_id' => $row['export_id'],
                'export_type' => Export::getTypes($row['export_type']),
                'export_filters' => $row['export_filters'],
                'export_records' => $row['export_records'],
                'export_created' => MyDate::formatDate($row['export_created']),
                'export_started' => MyDate::formatDate($row['export_started']),
                'export_finished' => MyDate::formatDate($row['export_finished']),
                'export_download' => MyDate::formatDate($row['export_download']),
                'export_status' => Export::getStatuses($row['export_status']),
            ]);
            $count++;
        }
        return $count;
    }

    public static function formatFilter(array $filters): array
    {
        unset($filters['export'], $filters['fIsAjax'], $filters['fOutMode']);
        $row = [];
        foreach ($filters as $key => $value) {
            switch ($key) {
                case 'export_type':
                    $filters[$key] = Export::getTypes($value);
                    break;
                case 'export_status':
                    $filters[$key] = Export::getStatuses($value);
            }
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
