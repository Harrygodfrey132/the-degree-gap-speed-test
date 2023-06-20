<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_Contribution_Detail'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table--hovered">
                <tr>
                    <td style="width: 35%;"><?php echo Label::getLabel('LBL_FULL_NAME'); ?></td>
                    <td><?php echo ucfirst($data['bcontributions_author_first_name'] . ' ' . $data['bcontributions_author_last_name']); ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_EMAIL'); ?></td>
                    <td><?php echo $data['bcontributions_author_email']; ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_PHONE'); ?></td>
                    <td><?php echo $data['bcontributions_author_phone']; ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_POSTED_ON'); ?></td>
                    <td><?php echo MyDate::formatDate($data['bcontributions_added_on']); ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_STATUS'); ?></td>
                    <td><?php echo $statusArr[$data['bcontributions_status']]; ?></td>
                </tr>
                <?php if (!empty($fileData)) { ?>
                    <tr>
                        <td><?php echo Label::getLabel('LBL_ATTACHED_FILE'); ?></td>
                        <td><a target="_new" href="<?php echo MyUtility::makeUrl('Image', 'download', [Afile::TYPE_BLOG_CONTRIBUTION, $fileData['file_record_id']]); ?>"><?php echo $fileData['file_name']; ?></a></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
        <div class="pt-5">
            <h3 class="form-heading"><?php echo Label::getLabel('LBL_Update_Status'); ?></h3>
            <div class="pt-3">
                <?php
                $frm->setFormTagAttribute('class', 'form form_horizontal');
                $frm->developerTags['colClassPrefix'] = 'col-sm-';
                $frm->developerTags['fld_default_col'] = '12';
                $frm->setFormTagAttribute('onsubmit', 'updateStatus(this); return(false);');
                echo $frm->getFormHtml();
                ?>
            </div>
        </div>
    </div>
</div>