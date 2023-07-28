<?php

class ExportGroupClasses extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::GROUP_CLASSES;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'grpcls_title' => Label::getLabel('LBL_Class_Title'),
            'grpcls_type' => Label::getLabel('LBL_Type'),
            'teacher_name' => Label::getLabel('LBL_Teacher'),
            'grpcls_total_seats' => Label::getLabel('LBL_MAX_LEARNERS'),
            'grpcls_entry_fee' => Label::getLabel('LBL_Entry_Fee'),
            'grpcls_start_datetime' => Label::getLabel('LBL_START_TIME'),
            'grpcls_end_datetime' => Label::getLabel('LBL_END_TIME'),
            'grpcls_added_on' => Label::getLabel('LBL_CREATED'),
            'grpcls_status' => Label::getLabel('LBL_STATUS'),
        ];
        return [
            'CONCAT(teacher.user_first_name, " ", teacher.user_last_name) as teacher_name',
            'IFNULL(gclang.grpcls_title, grpcls.grpcls_title) as grpcls_title',
            'grpcls_type', 'grpcls_total_seats', 'grpcls_entry_fee',
            'grpcls_start_datetime', 'grpcls_end_datetime', 'grpcls_added_on', 'grpcls_status',
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'grpcls_title' => $row['grpcls_title'],
                'grpcls_type' => GroupClass::getClassTypes($row['grpcls_type']),
                'teacher_name' => $row['teacher_name'],
                'grpcls_total_seats' => $row['grpcls_total_seats'],
                'grpcls_entry_fee' => MyUtility::formatMoney($row['grpcls_entry_fee']),
                'grpcls_start_datetime' => MyDate::formatDate($row['grpcls_start_datetime']),
                'grpcls_end_datetime' => MyDate::formatDate($row['grpcls_end_datetime']),
                'grpcls_added_on' => MyDate::formatDate($row['grpcls_added_on']),
                'grpcls_status' => GroupClass::getStatuses($row['grpcls_status']),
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
                case 'grpcls_start_datetime':
                case 'grpcls_end_datetime':
                    $filters[$key] = MyDate::formatDate($value);
                    break;
                case 'grpcls_type':
                    $filters[$key] = GroupClass::getClassTypes($value);
                    break;
                case 'grpcls_status':
                    $filters[$key] = GroupClass::getStatuses($value);
                    break;
            }
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
