<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$langFrm->setFormTagAttribute('class', 'form layout--' . $formLayout);
$langFrm->setFormTagAttribute('onsubmit', 'setupLangFaq(' . $langFrm->getFormTagAttribute('name') . '); return(false);');
$langFrm->developerTags['colClassPrefix'] = 'col-md-';
$langFrm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <h4><?php echo Label::getLabel('LBL_Faq_Setup'); ?></h4>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a href="javascript:void(0);" onclick="editFaqForm(<?php echo $faqId ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                    <?php
                    if ($faqId > 0) {
                        foreach ($languages as $langId => $langName) {
                    ?>
                            <li><a class="lang-form-js <?php echo ($lang_id == $langId) ? 'active' : '' ?>" href="javascript:void(0);" onclick="editFaqLangForm(<?php echo $faqId ?>, <?php echo $langId; ?>);"><?php echo $langName; ?></a></li>
                    <?php
                        }
                    }
                    ?>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $langFrm->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>