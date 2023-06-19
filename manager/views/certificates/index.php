<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5> <?php echo Label::getLabel('LBL_MANAGE_CERTIFICATES'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
        </div>
        <div class="card">
            <div class="card-table">
                <div class="tablewrap">
                    <div id="listing"><?php echo Label::getLabel('LBL_Processing...'); ?></div>
                </div>
            </div>
        </div>
    </div>
</main>