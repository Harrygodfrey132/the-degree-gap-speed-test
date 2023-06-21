<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title">
                <?php echo Label::getLabel('LBL_REQUEST_DETAIL'); ?>
            </h3>
        </div>
    </div>
    <div class="card-table">
        <div class="table-responsive">
            <table class="table table--details">
                <tbody>
                    <tr>
                        <td><strong><?php echo Label::getLabel('LBL_Username'); ?>:</strong> <?php echo $data['user_first_name'] . ' ' . $data['user_last_name']; ?></td>
                        <td><strong><?php echo Label::getLabel('LBL_Request_Added'); ?>:</strong> <?php echo MyDate::formatDate($data['gdpreq_added_on']); ?></td>
                        <td><strong><?php echo Label::getLabel('LBL_REQUEST_MODIFIED'); ?>:</strong> <?php echo ($data['gdpreq_status'] == GdprRequest::STATUS_PENDING) ? Label::getLabel('LBL_NA') : MyDate::formatDate($data['gdpreq_updated_on']); ?></td>
                    </tr>
                    <tr>
                        <td colspan="3"><strong><?php echo Label::getLabel('LBL_Erasure_Request_Reason'); ?>:</strong>
                            <?php echo nl2br($data['gdpreq_reason']); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="pt-5">
            <?php if ($data['gdpreq_status'] == GdprRequest::STATUS_PENDING) { ?>
                <h3 class="form-heading"><?php echo Label::getLabel('LBL_Change_Status'); ?></h3>
                <?php
                $frm->setFormTagAttribute('class', 'form form_horizontal');
                $frm->setFormTagAttribute('onsubmit', 'updateStatus(this); return false;');
                $frm->developerTags['colClassPrefix'] = 'col-sm-';
                $frm->developerTags['fld_default_col'] = '10';
                echo $frm->getFormHtml();
                ?>

            <?php } ?>
        </div>
    </div>
</div>