<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'return false;');
$fld = $frm->getField('biblecontent_url');
$fld->htmlAfterField = "<small>" . Label::getLabel("HTMLAFTERFIELD_VIDEO_CONTENT_URL_TEXT") . ".</small>";

?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_Video_Content'); ?></h3>
        </div>
    </div>
    <div class="card-body tabs-container">
        <nav class="tab tab-inline border-bottom">
            <ul class="tabs-nav">
                <li><a class="active" href="javascript:void(0)" onclick="addForm(<?php echo $contentId ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                <?php
                $inactive = ($contentId == 0) ? 'fat-inactive' : '';
                foreach ($languages as $langId => $langName) {
                ?>
                    <li class="<?php echo $inactive; ?>"><a href="javascript:void(0);" <?php if ($contentId > 0) { ?> onclick="addLangForm(<?php echo $contentId ?>, <?php echo $langId; ?>);" <?php } ?>><?php echo $langName; ?></a></li>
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