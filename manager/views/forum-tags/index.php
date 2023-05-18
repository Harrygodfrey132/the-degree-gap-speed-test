<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class='page-alert'>
    <div class="alert alert--info">
        <span><?php echo CommonHelper::replaceStringData(Label::getLabel('LBL_Please_check_before_adding/approving_a_tag_special_symbols_except_{allowed-special-chars}_should_not_be_the_part_of_tag'), ['{allowed-special-chars}' => ForumTag::allowedSpecialCharacters()]); ?></span>
    </div>
</div>
<div class='page'>
    <div class='fixed_container'>
        <div class="row">
            <div class="space">
                <div class="page__title">
                    <div class="row">
                        <div class="col--first">
                            <span class="page__icon"><i class="ion-android-star"></i></span>
                            <h5><?php echo Label::getLabel('LBL_Manage_Forum_Tags'); ?> </h5>
                            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
                        </div>
                        <div class="col-lg-auto">
                            <div class="buttons-group">
                                <?php if ($canEdit) { ?>
                                    <a href="javascript:void(0);" onclick="form(0);" class="btn-primary"><?php echo Label::getLabel('LBL_ADD_NEW_TAG'); ?></a>
                                <?php } ?>
                                <a href="javascript:void(0);" onclick="exportCSV();" class="btn-primary"><?php echo Label::getLabel('LBL_EXPORT'); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
                <section class="section searchform_filter">
                    <div class="sectionhead">
                        <h4> <?php echo Label::getLabel('LBL_SEARCH'); ?></h4>
                    </div>
                    <div class="sectionbody space togglewrap" style="display:none;">
                        <?php
                        $frmSearch->setFormTagAttribute('onsubmit', 'search(this); return(false);');
                        $frmSearch->setFormTagAttribute('class', 'web_form');
                        $frmSearch->developerTags['colClassPrefix'] = 'col-md-';
                        $frmSearch->developerTags['fld_default_col'] = 3;
                        $btn_clear = $frmSearch->getField('btn_clear');
                        $btn_clear->addFieldTagAttribute('onclick', 'clearSearch()');
                        echo $frmSearch->getFormHtml();
                        ?>
                    </div>
                </section>
                <section class="section">
                    <div class="sectionbody">
                        <div class="tablewrap">
                            <div id="listing"> <?php echo Label::getLabel('LBL_PROCESSING'); ?></div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>