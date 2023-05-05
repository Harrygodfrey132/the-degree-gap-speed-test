<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$arr_flds = [
    'export_id' => Label::getLabel('LBL_ID'),
    'export_type' => Label::getLabel('LBL_TYPE'),
    'export_filters' => Label::getLabel('LBL_FILTERS'),
    'export_records' => Label::getLabel('LBL_RECORDS'),
    'export_created' => Label::getLabel('LBL_SCHEDULED'),
    'export_started' => Label::getLabel('LBL_STARTED'),
    'export_finished' => Label::getLabel('LBL_COMPLETED'),
    'export_download' => Label::getLabel('LBL_DOWNLOADED'),
    'export_status' => Label::getLabel('LBL_STATUS'),
    'action' => Label::getLabel('LBL_ACTION'),
];
$tbl = new HtmlElement('table', ['width' => '100%', 'class' => 'table table--hovered table-responsive']);
$th = $tbl->appendElement('thead')->appendElement('tr');
foreach ($arr_flds as $val) {
    $e = $th->appendElement('th', [], $val);
}

foreach ($rows as $row) {
    $tr = $tbl->appendElement('tr');
    foreach ($arr_flds as $key => $val) {
        $td = $tr->appendElement('td', ['style' => 'max-width: 500px;']);
        switch ($key) {
            case 'export_type':
                $td->appendElement('plaintext', [], Export::getTypes($row[$key]));
                break;
            case 'export_filters':
                $filters = implode(", ", $row[$key]);
                if (empty($filters)) {
                    $filters = Label::getLabel('EXP_ALL_RECORDS');
                }
                $td->appendElement('plaintext', [], $filters);
                break;
            case 'export_status':
                $td->appendElement('plaintext', [], Export::getStatuses($row[$key]));
                break;
            case 'export_created':
            case 'export_started':
            case 'export_finished':
            case 'export_download':
                $td->appendElement('plaintext', [], MyDate::formatDate($row[$key]));
                break;
            case 'action':
                $ul = $td->appendElement("ul", ["class" => "actions"]);
                $li = $ul->appendElement("li");
                $li->appendElement('a', ['href' => MyUtility::makeUrl('Exports', 'download', [$row['export_id']]), 'class' => 'button small green', 'title' => Label::getLabel('LBL_Download')], '<i class="ion-save icon">D</i>', true);
                break;
            default:
                $td->appendElement('plaintext', [], $row[$key]);
                break;
        }
    }
}
if (count($rows) == 0) {
    $tbl->appendElement('tr')->appendElement('td', ['colspan' => count($arr_flds)], Label::getLabel('LBL_No_Records_Found'));
}
echo $tbl->getHtml();
echo FatUtility::createHiddenFormFromData($post, ['name' => 'srchFormPaging']);
$pagingArr = ['pageCount' => ceil($recordCount / $post['pagesize']), 'page' => $post['pageno'], 'pageSize' => $post['pagesize'], 'recordCount' => $recordCount];
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
