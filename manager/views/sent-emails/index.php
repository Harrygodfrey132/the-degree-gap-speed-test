<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Sent_Emails_List'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
        </div>
        <div class="card">
            <div class="card-head">
                <h4><?php echo Label::getLabel('LBL_Sent_Emails_List'); ?> </h4>
            </div>
            <div class="card-table">
                <div id="emails-list" class="table-responsive">
                    <?php echo Label::getLabel('LBL_Processing...'); ?>
                </div>
            </div>
        </div>
    </div>
</main>