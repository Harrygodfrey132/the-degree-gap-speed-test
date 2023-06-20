<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$slideFrm->setFormTagAttribute('class', 'form form_horizontal');
$slideFrm->setFormTagAttribute('onsubmit', 'setup(this); return(false);');
$slideFrm->developerTags['colClassPrefix'] = 'col-md-';
$slideFrm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_SLIDE_SETUP'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a class="active" href="javascript:void(0)" onclick="slideForm(<?php echo $slide_id ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                    <li class="<?php echo ($slide_id == 0) ? 'fat-inactive' : ''; ?>"><a href="javascript:void(0)" <?php if ($slide_id > 0) { ?> onclick="slideMediaForm(<?php echo $slide_id ?>);" <?php } ?>><?php echo Label::getLabel('LBL_Media'); ?></a></li>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $slideFrm->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>