<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$langFrm->setFormTagAttribute('id', 'bpCat');
$langFrm->setFormTagAttribute('class', 'form layout--' . $formLayout);
$langFrm->setFormTagAttribute('onsubmit', 'langSetup(this); return(false);');
$langFrm->developerTags['colClassPrefix'] = 'col-md-';
$langFrm->developerTags['fld_default_col'] = 12;
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title"><?php echo Label::getLabel('LBL_Blog_Post_Setup'); ?></h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a href="javascript:void(0);" onclick="blogPostForm(<?php echo $post_id ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                    <li><a href="javascript:void(0);" onclick="linksForm(<?php echo $post_id ?>);"><?php echo Label::getLabel('LBL_Link_Category'); ?></a></li>
                    <?php
                    if ($post_id > 0) {
                        foreach ($languages as $langId => $langName) {
                    ?>
                            <li><a class="<?php echo ($post_lang_id == $langId) ? 'active' : '' ?>" href="javascript:void(0);" onclick="langForm(<?php echo $post_id ?>, <?php echo $langId; ?>);"><?php echo $langName; ?></a></li>
                    <?php
                        }
                    }
                    ?>
                    <li><a href="javascript:void(0);" onclick="postImages(<?php echo $post_id ?>);"><?php echo Label::getLabel('LBL_Post_Images'); ?></a></li>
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