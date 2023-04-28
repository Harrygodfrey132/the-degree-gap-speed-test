<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php
reset($blockTypes);
$key = key($blockTypes);
?>
<div class='page'>
    <div class='fixed_container'>
        <div class="row">
            <div class="space">
                <div class="page__title">
                    <div class="row">
                        <div class="col--first">
                            <span class="page__icon"><i class="ion-android-star"></i></span>
                            <h5><?php echo Label::getLabel('LBL_Manage_Content_Blocks'); ?> </h5>
                            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
                        </div>
                    </div>
                </div>
                <div class="tabs_nav_container vertical">
                    <ul class="tabs_nav outerul blocksTabJs">
                        <?php $count = 1; ?>
                        <?php if (!empty($blockTypes)) { ?>
                            <?php foreach ($blockTypes as $type => $label) { ?>

                                <li>
                                    <a class="<?php echo ($key == $type) ? 'active' : ''; ?>" data-type = "<?php echo $type; ?>" href="javascript:void(0);" onclick="searchBlocks(<?php echo $type; ?>)">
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
        </div>
    </div>
</div>
<script type="text/javascript">
    var type = <?php echo $key; ?>;
</script>