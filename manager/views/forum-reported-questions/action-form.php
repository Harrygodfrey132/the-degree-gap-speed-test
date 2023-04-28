<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$frm->setFormTagAttribute('id', 'actionForm');
$frm->setFormTagAttribute('class', 'web_form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'setupAction(this); return(false);');
?>
<span class="gap"></span>
<span class="gap"></span>
<section class="section">
    <div class="sectionhead">
        <h4><?php echo Label::getLabel('LBL_ACTION_FORM'); ?></h4>
    </div>
    <div class="sectionbody">
<?php echo $frm->getFormHtml(); ?>
    </div>
</section>