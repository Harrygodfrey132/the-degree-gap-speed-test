<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$pageLangFrm->setFormTagAttribute('class', 'form layout--' . $formLayout);
#$pageLangFrm->setFormTagAttribute('onsubmit', 'setupLangPageData(this); return(false);');
$pageLangFrm->setFormTagAttribute('id', 'page-lang-data');
$pageLangFrm->developerTags['colClassPrefix'] = 'col-md-';
$pageLangFrm->developerTags['fld_default_col'] = 12;
$edFld = $pageLangFrm->getField('plang_helping_text');
$edFld->htmlBeforeField = '<br/><a class="themebtn btn-primary" onClick="resetToDefaultContent();" href="javascript:void(0)">Reset Editor Content to default</a>';
?>
<!-- editor's default content[ -->
<div id="editor_default_content" style="display:none;">
    <?php echo (isset($epageData)) ? html_entity_decode($epageData['epage_default_content']) : ''; ?>
</div>
<!-- ] -->
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_PAGE_LANG_SETUP'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
        <ul>
            <?php foreach ($languages as $langId => $langName) { ?>
                <li>
                    <a class="<?php echo ($plang_lang_id == $langId) ? 'active' : '' ?>" href="javascript:void(0);" onclick="langForm(<?php echo $plang_id ?>, <?php echo $langId; ?>);">
                        <?php echo $langName; ?>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </nav>
</div>
<div class="form-edit-body p-4">
    <?php
    echo $pageLangFrm->getFormTag();
    echo $pageLangFrm->getFormHtml(false);
    echo '</form>';
    ?>
</div>