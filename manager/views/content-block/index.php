<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php
reset($blockTypes);
$key = key($blockTypes);
?>
<main class="main">
    <div class="container">
        <div class="page__title">
            <h5><?php echo Label::getLabel('LBL_Manage_Content_Blocks'); ?> </h5>
        </div>
        <div class="breadcrumb-wrap">
            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
        </div>
        <div class="tabs_nav_container vertical">
            <ul class="tabs_nav outerul blocksTabJs">
                <?php $count = 1; ?>
                <?php if (!empty($blockTypes)) { ?>
                    <?php foreach ($blockTypes as $type => $label) { ?>

                        <li>
                            <a class="<?php echo ($key == $type) ? 'active' : ''; ?>" data-type="<?php echo $type; ?>" href="javascript:void(0);" onclick="searchBlocks(<?php echo $type; ?>)">
                                <?php echo $label; ?>
                            </a>
                        </li>
                    <?php } ?>
                <?php } ?>
            </ul>
            <div id="frmBlock" class="tabs_panel_wrap">
                <div class="tabs_panel"></div>
            </div>
        </div>
    </div>
</main>
<script type="text/javascript">
    var type = <?php echo $key; ?>;
</script>