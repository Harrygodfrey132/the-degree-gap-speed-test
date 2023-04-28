<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'web_form layout--' . $formLayout);
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = '12';
$frm->setFormTagAttribute('onsubmit', 'setupContactReq(this); return(false);');
?>
<section class="section">
    <div class="sectionhead">
        <h4><?php echo Label::getLabel('LBL_CONTACT_TEAM'); ?></h4>
    </div>
    <div class="sectionbody space">
       
          
                <?php echo $frm->getFormHtml(); ?>
          
    </div>
</section>