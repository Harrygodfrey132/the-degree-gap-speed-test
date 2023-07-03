<?php

defined('SYSTEM_INIT') or die('Invalid Usage.');
$arrFlds = [
    'listserial' => Label::getLabel('LBL_srNo'),
    'tereq_reference' => Label::getLabel('LBL_REFERENCE_NUMBER'),
    'user_full_name' => Label::getLabel('LBL_NAME'),
    'user_email' => Label::getLabel('LBL_EMAIL'),
    'tereq_comments' => Label::getLabel('LBL_COMMENTS'),
    'tereq_date' => Label::getLabel('LBL_REQUESTED_ON'),
    'status' => Label::getLabel('LBL_STATUS'),
    'action' => Label::getLabel('LBL_ACTION'),
];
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
        $tdAttr = ('action' == $key) ? ['class' => 'align-right'] : [];
        $td = $tr->appendElement('td');
        switch ($key) {
            case 'listserial':
                $td->appendElement('plaintext', [], $srNo);
                break;
            case 'user_full_name':
                $td->appendElement('plaintext', [], CommonHelper::htmlEntitiesDecode(implode(" ", [$row['tereq_first_name'], $row['tereq_last_name']])));
                break;
            case 'tereq_comments':
                $td->appendElement('plaintext', [], nl2br($row[$key]), true);
                break;
            case 'status':
                $td->appendElement('plaintext', [], TeacherRequest::getStatuses($row['tereq_status']), true);
                break;
            case 'action':
                $data = [
                    'siteLangId' => $siteLangId,
                    'recordId' => $row['tereq_user_id']
                ];
                if ($canEdit) {
                    $data['otherButtons'] = [
                        [
                            'attr' => [
                                'href' => 'javascript:void(0)',
                                'onclick' => 'view(' . $row['tereq_id'] . ')',
                                'title' => Label::getLabel('LBL_VIEW', $siteLangId),
                            ],
                            'label' => '<svg class="svg" width="18" height="18">
                                                <use
                                                    xlink:href="' . CONF_WEBROOT_URL . 'images/sprite-actions.svg#view">
                                                </use>
                                         </svg>'
                        ],
                        [
                            'attr' => [
                                'href' => 'javascript:void(0)',
                                'onclick' => 'searchQualifications(' .  $row['tereq_user_id'] . ')',
                                'title' => Label::getLabel('LBL_QUALIFICATIONS', $siteLangId),
                            ],
                            'label' => '<svg class="svg" width="18" height="18">
                                                <use
                                                    xlink:href="' . CONF_WEBROOT_URL . 'images/sprite-actions.svg#qualifications">
                                                </use>
                                         </svg>'
                        ]
                    ];
                    if ($canEdit && empty($row['user_deleted']) && $row['tereq_status'] == TeacherRequest::STATUS_PENDING) {
                        $data['dropdownButtons']['otherButtons'] = [
                            [
                                'attr' => [
                                    'href' => 'javascript:void(0)',
                                    'onclick' => 'changeStatusForm(' . $row['tereq_id'] . ')',
                                    'title' => Label::getLabel('LBL_CHANGE_STATUS', $siteLangId),
                                ],
                                'label' => '<i class="icn">
                                                <svg class="svg" width="18" height="18">
                                                    <use
                                                        xlink:href="' . CONF_WEBROOT_URL . 'images/sprite-actions.svg#change-status">
                                                    </use>
                                                </svg>
                                            </i>' . Label::getLabel('LBL_CHANGE_STATUS', $siteLangId),
                            ]
                        ];
                    }
                }
                $actionItems = $this->includeTemplate('_partial/listing-action-buttons.php', $data, false, true);
                $td->appendElement('plaintext', $tdAttr, $actionItems, true);
                /* ] */
                break;
            case 'tereq_date':
                $td->appendElement('plaintext', [], MyDate::formatDate($row['tereq_date']));
                break;
            default:
                $td->appendElement('plaintext', [], $row[$key], true);
                break;
        }
    }
}
if (count($arrListing) == 0) {
    $tbl->appendElement('tr')->appendElement('td', ['colspan' => count($arrFlds)], Label::getLabel('LBL_NO_RECORDS_FOUND'));
}
echo $tbl->getHtml();
$postedData['page'] = $page;
echo FatUtility::createHiddenFormFromData($postedData, ['name' => 'srchFormPaging']);
$this->includeTemplate('_partial/pagination.php', $pagingArr, false);
