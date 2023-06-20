<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form_horizontal');
$frm->setFormTagAttribute('onsubmit', 'setup(this); return(false);');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$idFld = $frm->getField('tlang_id');
$idFld->addFieldTagAttribute('id', 'tlang_id');
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_TEACHING_LANGUAGE_SETUP'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a class="active" href="javascript:void(0);" onclick="form(<?php echo $tLangId ?>);"><?php echo Label::getLabel('LBL_GENERAL'); ?></a></li>
                    <?php
                    $inactive = ($tLangId == 0) ? 'fat-inactive' : '';
                    $mediaForm = ($tLangId > 0) ? 'onclick="mediaForm(' . $tLangId . ');"' : '';
                    foreach ($languages as $langId => $langName) {
                        $langForm = (intval($tLangId) > 0) ? 'onclick="langForm(' . $tLangId . ',' . $langId . ');"' : '';
                    ?>
                        <li class="<?php echo $inactive; ?>"><a href="javascript:void(0);" data-id="<?php echo $langId; ?>" <?php echo $langForm; ?>><?php echo $langName; ?></a></li>
                    <?php } ?>
                    <li class="<?php echo $inactive; ?>"><a href="javascript:void(0);" <?php echo $mediaForm; ?>><?php echo Label::getLabel('LBL_MEDIA'); ?></a></li>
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
<script>
    $('input[name="tlang_slug"]').on('change', function(e) {
        var slug = $(this).val();
        slug = slug.trim(slug.toLowerCase());
        slug = slug.replace(/[\s,<>\/\"&#%+?$@=]/g, "-");
        slug = slug.replace(/[\s\s]+/g, '-');
        slug = slug.replace(/[\-]+/g, '-');
        $(this).val(slug);
        if (slug != '') {
            checkUnique($(this), 'tbl_teach_languages', 'tlang_slug', 'tlang_id', $('#tlang_id'), []);
        }
    });
</script>