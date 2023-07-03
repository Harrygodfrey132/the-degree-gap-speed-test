<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$blockFrm->setFormTagAttribute('class', 'form form_horizontal');
$blockFrm->setFormTagAttribute('onsubmit', 'setup(this); return(false);');
$blockFrm->developerTags['colClassPrefix'] = 'col-md-';
$blockFrm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_Content_Pages_Setup'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a class="active" href="javascript:void(0)" onclick="addForm(<?php echo $cpage_id ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                    <?php
                    $inactive = ($cpage_id == 0) ? 'is-inactive' : '';
                    foreach ($languages as $langId => $langName) {
                    ?>
                        <li class="<?php echo $inactive; ?>">
                            <a href="javascript:void(0);" <?php if ($cpage_id > 0) { ?> onclick="langForm(<?php echo $cpage_id ?>, <?php echo $langId; ?>);" <?php } ?>>
                                <?php echo $langName; ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $blockFrm->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>