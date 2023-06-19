<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Manage_Payment_Methods'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
        </div>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="pMethodListing">
                        <?php echo Label::getLabel('LBL_Processing...'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>