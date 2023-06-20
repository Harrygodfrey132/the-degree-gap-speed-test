<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'setup(this); return(false);');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <h4><?php echo Label::getLabel('LBL_COURSE_LANGUAGE_SETUP'); ?></h4>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a class="active" href="javascript:void(0);"><?php echo Label::getLabel('LBL_GENERAL'); ?></a></li>
                    <?php
                    $inactive = ($cLangId == 0) ? 'fat-inactive' : '';
                    foreach ($languages as $langId => $langName) {
                    ?>
                        <li class="<?php echo $inactive; ?>"><a href="javascript:void(0);" data-id="<?php echo $langId; ?>" <?php if ($cLangId > 0) { ?> onclick="langForm(<?php echo $cLangId ?>, <?php echo $langId; ?>);" <?php } ?>><?php echo $langName; ?></a></li>
                    <?php } ?>
                    <!-- <li class="<?php echo $inactive; ?>"><a href="javascript:void(0);" onclick="mediaForm(<?php echo $cLangId; ?>);"><?php echo Label::getLabel('LBL_MEDIA'); ?></a></li> -->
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