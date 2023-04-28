<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$reprtStatusArr = ForumQuestion::getReportStatusArray();
?>
<section class="section">
    <div class="sectionhead">
        <h4><?php echo Label::getLabel('LBL_REPORT_INFORMATION'); ?></h4>
    </div>
    <div class="sectionbody space">
        <div class="repeatedrow">
            <form class="web_form form_horizontal">
                <div class="rowbody">
                    <div class="listview">
                        <dl class="list">
                            <dt><?php echo Label::getLabel('LBL_REPORT_TITLE'); ?></dt>
                            <dd><?php echo $records['fquerep_title']; ?></dd>
                        </dl>
                        <dl class="list">
                            <dt><?php echo Label::getLabel('LBL_COMMENT'); ?></dt>
                            <dd><?php echo nl2br($records['fquerep_comments']); ?></dd>
                        </dl>
                        <dl class="list">
                            <dt><?php echo Label::getLabel('LBL_REPORTED_BY'); ?></dt>
                            <dd><?php echo $records['username']; ?></dd>
                        </dl>
                        <dl class="list">
                            <dt><?php echo Label::getLabel('LBL_REPORTED_ON'); ?></dt>
                            <dd><?php echo MyDate::formatDate($records['fquerep_added_on']); ?></dd>
                        </dl>
                        <dl class="list">
                            <dt><?php echo Label::getLabel('LBL_ACTION'); ?></dt>
                            <dd><?php echo $reprtStatusArr[$records['fquerep_status']]; ?></dd>
                        </dl>
                        <dl class="list">
                            <dt><?php echo Label::getLabel('LBL_ADMIN_COMMENT'); ?></dt>
                            <dd>
                                <?php
                                if (0 < strlen($records['fquerep_admin_comments'])) {
                                    echo nl2br($records['fquerep_admin_comments']);
                                } else {
                                    echo Label::getLabel('LBL_Na');
                                }
                                ?>
                            </dd>
                        </dl>
                        <dl class="list">
                            <dt><?php echo Label::getLabel('LBL_ACTION_ON'); ?></dt>
                            <dd>
                                <?php
                                $updatedTime = strtotime($records['fquerep_updated_on']);
                                if ($updatedTime > 0) {
                                    echo MyDate::formatDate($records['fquerep_updated_on']);
                                } else {
                                    echo Label::getLabel('LBL_Na');
                                }
                                ?>
                            </dd>
                        </dl>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>