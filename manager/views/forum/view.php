<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="card">
    <div class="card-head">
        <div class="card-head-label">
            <h3 class="card-head-title">
                <?php echo Label::getLabel('LBL_QUESTION_Detail'); ?>
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="listview">
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_Added_By'); ?></dt>
                <dd><?php echo $records['username']; ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_Added_On'); ?></dt>
                <dd><?php echo MyDate::showDate($records['fque_added_on'], true); ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_STATUS'); ?></dt>
                <dd><?php echo $statusArr[$records['fque_status']]; ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_Title'); ?></dt>
                <dd><?php echo CommonHelper::htmlEntitiesDecode($records['fque_title']); ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_Description'); ?></dt>
                <dd><?php echo CommonHelper::htmlEntitiesDecode($records['fque_description']); ?></dd>
            </dl>
            <dl class="list">
                <dt><?php echo Label::getLabel('LBL_Binded_Tags'); ?></dt>
                <dd>
                    <?php
                    $tagsList = '';
                    if (1 > count($queTags)) {
                        $tagsList = Label::getLabel('LBL_NA');
                    } else {
                        foreach ($queTags as $key => $tag) {
                            $tagsList .= '<a href="javascript:void(0);" class="tags__item badge badge--curve">' . $tag . '</a>, ';
                        }
                    }
                    ?>
                    <div class="tags">
                        <?php echo rtrim($tagsList, ', '); ?>
                    </div>
                </dd>
            </dl>
        </div>
    </div>
</div>