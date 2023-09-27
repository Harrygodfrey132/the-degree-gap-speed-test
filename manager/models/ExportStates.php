<?php

class ExportStates extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::STATES;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'state_name' => Label::getLabel('LBL_Name'),
            'state_code' => Label::getLabel('LBL_Code'),
            'state_country' => Label::getLabel('LBL_COUNTRY'),
            'state_active' => Label::getLabel('LBL_Status'),
        ];
        return [
            'IFNULL(stlang.state_name, st.state_identifier) as state_name', 'st.state_code', 'c.country_identifier', 'st.state_status'
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'state_name' => $row['state_name'],
                'state_code' => $row['state_code'],
                'state_country' => $row['country_identifier'],
                'state_active' => AppConstant::getActiveArr($row['state_status']),
            ]);
            $count++;
        }
        return $count;
    }
}
