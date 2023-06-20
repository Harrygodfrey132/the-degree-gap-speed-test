<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'setup(this); return(false);');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <h4><?php echo Label::getLabel('LBL_navigation_Setup'); ?></h4>
    </div>
    <div class="card-body">
        <div class="tabs-container responsive flat">
            <ul class="tabs-nav">
                <li><a class="active" href="javascript:void(0)" onclick="addForm(<?php echo $nav_id ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                <?php
                $inactive = ($nav_id == 0) ? 'fat-inactive' : '';
                foreach ($languages as $langId => $langName) {
                ?>
                    <li class="<?php echo $inactive; ?>"><a href="javascript:void(0);" <?php if ($nav_id > 0) { ?> onclick="langForm(<?php echo $nav_id ?>, <?php echo $langId; ?>);" <?php } ?>>
                            <?php echo $langName; ?></a></li>
                <?php } ?>
            </ul>
            <div class="tabs-wrap">
                <div class="tabs_panel">
                    <?php echo $frm->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>