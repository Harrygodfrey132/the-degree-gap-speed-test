<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
?>
<div class="card-head">
    <div class="card-head-label">
        <h3 class="card-head-title"><?php echo Label::getLabel('LBL_VIEW_USER_DETAIL'); ?></h3>
    </div>
</div>
<div class="form-edit-body p-0">
    <table class="table table-coloum">
        <tbody>
            <tr>
                <th><?php echo Label::getLabel('LBL_Addresses'); ?></th>
            </tr>
            <tr>
                <?php foreach ($addresses as $key => $value) { ?>
                    <td>
                        <?php echo $value['usradd_adress']; ?>,
                        <?php echo $value['usradd_phone']; ?>,
                        <?php echo $value['usradd_city']; ?>,
                        <?php echo $value['state_name']; ?>,
                        <?php echo $value['country_name']; ?>
                    </td>
                <?php } ?>
            </tr>
        </tbody>
    </table>
</div>