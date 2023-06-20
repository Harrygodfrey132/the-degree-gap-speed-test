<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Meta_Tags_Setup'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
            <div class="action-toolbar">
                <a href="javascript:void(0);" onclick="exportCSV();" class="btn btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
            </div>
        </div>
        <div class="tabs-container vertical">
            <ul class="tabs-nav">
                <?php
                $itr = 0;
                foreach ($tabsArr as $metaType => $metaDetail) {
                ?>
                    <li><a class="<?php echo ($activeTab == $metaType) ? 'active' : '' ?>" href="javascript:void(0)" onClick="listMetaTags(<?php echo "'$metaType'"; ?>)"><?php echo $metaDetail['name']; ?></a></li>
                <?php
                    $itr++;
                }
                ?>
            </ul>
            <div class="tabs-wrap">
                <div class="tabs-container" id="frmBlock"></div>
            </div>
        </div>
    </div>
</main>