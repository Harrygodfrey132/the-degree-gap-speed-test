<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'setup(this); return(false);');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title">
                <?php echo Label::getLabel('LBL_REPORT_REASON_SETUP'); ?>
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a class="active" href="javascript:void(0)"><?php echo Label::getLabel('LBL_GENERAL'); ?></a></li>
                    <?php
                    $inactive = (0 == $id) ? 'is-inactive' : '';
                    foreach ($languages as $langId => $langName) {
                    ?>
                        <li class="<?php echo $inactive; ?>"><a href="javascript:void(0);" data-id="<?php echo $langId; ?>" onclick="langForm(<?php echo $id ?>, <?php echo $langId; ?>);"><?php echo $langName; ?></a></li>
                    <?php } ?>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $frm->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>