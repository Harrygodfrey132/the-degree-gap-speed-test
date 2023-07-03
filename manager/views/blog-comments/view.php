<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_Comment_Details'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table--hovered">
                <tr>
                    <td style="width: 35%;"><?php echo Label::getLabel('LBL_Full_Name'); ?></td>
                    <td><?php echo ucfirst($data['bpcomment_author_name']); ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_Email'); ?></td>
                    <td><?php echo $data['bpcomment_author_email']; ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_Posted_On'); ?></td>
                    <td><?php echo MyDate::formatDate($data['bpcomment_added_on']); ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_Blog_Post_Title'); ?></td>
                    <td><?php echo $data['post_title']; ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_Comment'); ?></td>
                    <td><?php echo nl2br($data['bpcomment_content']); ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_User_IP'); ?></td>
                    <td><?php echo $data['bpcomment_user_ip']; ?></td>
                </tr>
                <tr>
                    <td><?php echo Label::getLabel('LBL_User_Agent'); ?></td>
                    <td><?php echo $data['bpcomment_user_agent']; ?></td>
                </tr>
            </table>
        </div>
        <div class="pt-5">
            <h3 class="form-heading"><?php echo Label::getLabel('LBL_Update_Status'); ?></h3>
            <div class="pt-2">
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