<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
if (0 == count($records)) {
    $this->includeTemplate('_partial/no-record-found.php');
    return;
}
$arrFields = [
    'user_detail' => Label::getLabel('LBL_Comment_basic_info'),
    'fquecom_comment' => Label::getLabel('LBL_Forum_Comment'),
];
$tbl = new HtmlElement('table', ['class' => 'table table--styled table--responsive table--aligned-middle']);
$th = $tbl->appendElement('tr', ['class' => 'title-row']);
foreach ($arrFields as $key => $val) {
    if ($key == 'fquecom_comment') {
        $th->appendElement('th', ["width" => "65%"], $val);
        continue;
    }
    if ($key == 'sno') {
        $th->appendElement('th', ['style' => "width:8%"], $val);
        continue;
    }
    $th->appendElement('th', [], $val);
}
foreach ($records as $sn => $comment) {
    $tr = $tbl->appendElement('tr', ['id' => 'myqueid_' . $comment['fquecom_id']]);
    foreach ($arrFields as $key => $val) {
        $td = $tr->appendElement('td')->appendElement('div', ['class' => 'flex-cell']);
        switch ($key) {
            case 'sno':
                $td->appendElement('plaintext', [], $srNo);
                break;
            case 'fquecom_comment':
                $td->appendElement('div', ['class' => 'flex-cell__content'], nl2br($comment[$key]), true);
                break;
            case 'user_detail':
                $dv = $td->appendElement('div', ['class' => 'flex-cell__content']);
                $dv->appendElement('div', [], '<strong>' . Label::getLabel('LBL_Forum_commented_by') . ':</strong>', true);
                $dv->appendElement('div', [], $comment['user_first_name'] . ' ' . $comment['user_last_name'], true);
                $dv->appendElement('div', [], '<strong>' . Label::getLabel('LBL_Forum_comment_Accepted') . ':</strong>', true);
                $dv->appendElement('div', [], (1 == $comment['fquecom_accepted'] ? Label::getLabel('LBL_Yes') : '-'), true);
                $dv->appendElement('div', [], '<strong>' . Label::getLabel('LBL_Forum_Comment_Added_on') . ':</strong>', true);
                $dv->appendElement('div', [], MyDate::showDate($comment['fquecom_added_on'], true), true);
                $dv->appendElement('div', [], '<strong>' . Label::getLabel('LBL_Forum_Comment_likes') . ':</strong> ', true);
                $dv->appendElement('div', [], $comment['fstat_likes'], true);
                $dv->appendElement('div', [], '<strong>' . Label::getLabel('LBL_Forum_Comment_dislikes') . ':</strong> ', true);
                $dv->appendElement('div', [], $comment['fstat_dislikes'], true);
                break;
            default:
                $td->appendElement('div', ['class' => 'flex-cell__content'], $comment[$key], true);
                break;
        }
    }
}
echo $tbl->getHtml();
$postedData['page'] = $page;
echo FatUtility::createHiddenFormFromData($postedData, ['name' => 'frmUserSearchPaging']);
$pagingArr = [
    'pageCount' => $pageCount,
    'page' => $page,
    'pageSize' => $pageSize,
    'recordCount' => $recordCount,
    'callBackJsFunc' => 'goToCommentsSearchPage'
];
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
