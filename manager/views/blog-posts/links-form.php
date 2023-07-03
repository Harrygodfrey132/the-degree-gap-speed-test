<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frmLinks->setFormTagAttribute('class', 'form form_horizontal');
$frmLinks->setFormTagAttribute('onsubmit', 'setupPostCategories(this); return(false);');
$frmLinks->developerTags['colClassPrefix'] = 'col-md-';
$frmLinks->developerTags['fld_default_col'] = 12;
$fld_div = $frmLinks->getField('categories');
$fld_div->fieldWrapper = ['<div class="box--scroller">', '</div>'];
?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title">
                <?php echo Label::getLabel('LBL_Link_Blog_Post_To_Categories'); ?>
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="tabs-container">
            <nav class="tab tab-inline border-bottom">
                <ul class="tabs-nav">
                    <li><a href="javascript:void(0);" onclick="blogPostForm(<?php echo $post_id ?>);"><?php echo Label::getLabel('LBL_General'); ?></a></li>
                    <li><a class="active" href="javascript:void(0);" onclick="linksForm(<?php echo $post_id ?>);"><?php echo Label::getLabel('LBL_Link_Category'); ?></a></li>
                    <?php
                    if ($post_id > 0) {
                        foreach ($languages as $langId => $langName) {
                    ?>
                            <li><a href="javascript:void(0);" onclick="langForm(<?php echo $post_id ?>, <?php echo $langId; ?>);"><?php echo $langName; ?></a></li>
                    <?php
                        }
                    }
                    ?>
                    <li><a href="javascript:void(0);" onclick="postImages(<?php echo $post_id ?>);"><?php echo Label::getLabel('LBL_Post_Images'); ?></a></li>
                </ul>
            </nav>
            <div class="tabs-wrap mt-5">
                <div class="tabs_panel">
                    <?php echo $frmLinks->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>
</div>