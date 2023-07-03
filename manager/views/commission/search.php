<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$arrFlds = [
    'listserial' => Label::getLabel('LBL_SRNO'),
    'comm_user_id' => Label::getLabel('LBL_TEACHER'),
    'comm_lessons' => Label::getLabel('LBL_LESSON_FEES_[%]'),
    'comm_classes' => Label::getLabel('LBL_CLASS_FEES_[%]'),
    'comm_courses' => Label::getLabel('LBL_COURSES_FEES_[%]'),
    'action' => Label::getLabel('LBL_ACTION')
];
if (!Course::isEnabled()) {
    unset($arrFlds['comm_courses']);
}
$tbl = new HtmlElement('table', ['width' => '100%', 'class' => 'table']);
$th = $tbl->appendElement('thead')->appendElement('tr');
foreach ($arrFlds as $val) {
    $e = $th->appendElement('th', [], $val);
}
$srNo = $page == 1 ? 0 : $pageSize * ($page - 1);
foreach ($arrListing as $sn => $row) {
    $srNo++;
    $tr = $tbl->appendElement('tr');
    foreach ($arrFlds as $key => $val) {
        $td = $tr->appendElement('td');
        switch ($key) {
            case 'listserial':
                $td->appendElement('plaintext', [], $srNo);
                break;
            case 'comm_user_id':
                $str = "<span class='label label-success'>" . Label::getLabel('LBL_GLOBAL_COMMISSION') . "</span>";
                if (!empty($row['user_id'])) {
                    $str = $row['user_first_name'] . ' ' . $row['user_last_name'];
                }
                $td->appendElement('plaintext', [], $str, true);
                break;
            case 'action':
                $ul = $td->appendElement("ul", ["class" => "actions"]);
                $li = $ul->appendElement("li");
                $li->appendElement('a', ['href' => 'javascript:void(0)', 'class' => 'button small green', 'title' => Label::getLabel('LBL_HISTORY'), "onclick" => "viewHistory(" . $row['user_id'] . ")"], '<i class="ion-grid icon"></i>', true);
                if ($canEdit) {
                    $li = $ul->appendElement("li");
                    $li->appendElement('a', ['href' => 'javascript:void(0)', 'class' => 'button small green', 'title' => Label::getLabel('LBL_EDIT'), "onclick" => "commissionForm(" . $row['comm_id'] . ")"], '<svg class="svg" width="18" height="18"><use xlink:href="/admin/images/retina/sprite-actions.svg#edit"></use></svg>', true);
                    if (!empty($row['comm_user_id'])) {
                        $li = $ul->appendElement("li");
                        $li->appendElement('a', ['href' => 'javascript:void(0)', 'class' => 'button small green', 'title' => Label::getLabel('LBL_DELETE'), "onclick" => "delete('" . $row['comm_id'] . "')"], '<svg class="svg" width="18" height="18"><use xlink:href="/admin/images/retina/sprite-actions.svg#delete"></use></svg>', true);
                    }
                }
                break;
            default:
                $td->appendElement('plaintext', [], $row[$key] ?? '-');
                break;
        }
    }
}

if (count($arrListing) == 0) {
    $tbl->appendElement('tr')->appendElement('td', ['colspan' => count($arrFlds)], Label::getLabel('LBL_NO_RECORDS_FOUND'));
}
echo $tbl->getHtml();
echo FatUtility::createHiddenFormFromData($postedData, ['name' => 'frmCommPaging']);
$pagingArr = ['pageCount' => $pageCount, 'page' => $page, 'pageSize' => $pageSize, 'recordCount' => $recordCount];
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
