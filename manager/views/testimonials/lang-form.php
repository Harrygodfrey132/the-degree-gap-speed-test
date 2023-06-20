<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$langFrm->setFormTagAttribute('class', 'form form_horizontal layout--' . $formLayout);
$langFrm->setFormTagAttribute('onsubmit', 'setupLangTestimonial(this); return(false);');
$langFrm->developerTags['colClassPrefix'] = 'col-md-';
$langFrm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_Testimonial_Setup'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a href="javascript:void(0);" onclick="editTestimonialForm(<?php echo $testimonialId ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                    <?php
                    if ($testimonialId > 0) {
                        foreach ($languages as $langId => $langName) {
                    ?>
                            <li><a class="lang-form-js <?php echo ($lang_id == $langId) ? 'active' : '' ?>" href="javascript:void(0);" onclick="editTestimonialLangForm(<?php echo $testimonialId ?>, <?php echo $langId; ?>);"><?php echo $langName; ?></a></li>
                    <?php
                        }
                    }
                    ?>
                    <li><a href="javascript:void(0);" <?php if ($testimonialId > 0) { ?> onclick="testimonialMediaForm(<?php echo $testimonialId ?>);" <?php } ?>><?php echo Label::getLabel('LBL_Media'); ?></a></li>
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