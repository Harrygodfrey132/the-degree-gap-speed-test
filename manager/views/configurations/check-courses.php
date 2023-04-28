<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<section class="section">
    <div class="sectionhead">
        <h2><?php echo Label::getLabel('LBL_CONFIRMATION'); ?></h2>
    </div>
    <div class="sectionbody space">

           
                    <?php if ((isset($stats['teachers']) && isset($stats['courses'])) || ($stats['orders'] > 0 && $stats['amount'] > 0)) { ?>
                        <h4><?php echo Label::getLabel('LBL_CONFIRM_COURSE_DEACTIVATION'); ?></h4>
                       
                        <ul class="site-stats">
                            <?php if (isset($stats['teachers']) && isset($stats['courses'])) { ?>
                                <li>

                                <div class="box box--white box--stats site-stats-item">
                                    <div class="box__body">
                                    <img src="<?php echo CONF_WEBROOT_URL ?>images/stat-courses.svg" alt="" class="stats__icon">
                                        <h6 class="-txt-uppercase"> <?php echo Label::getLabel('LBL_COURSES'); ?></h6>
                                        <h3 class="counter"><?php echo $stats['courses']; ?></h3>
                                        <p><strong><?php echo $stats['teachers']; ?></strong> <?php echo Label::getLabel('LBL_TEACHERS');?></p>
                                        
                                        <a class="stats__link" href="<?php echo MyUtility::makeUrl('Courses') ?>" target="_blank"><?php echo Label::getLabel('LBL_VIEW_COURSES') ?></a>
                                    </div>
                                </div>
                            </li>
                            <?php } ?>
                            <?php if ($stats['orders'] > 0 && $stats['amount'] > 0) { ?>
                                <li>

                                <div class="box box--white box--stats site-stats-item">
                                    <div class="box__body">
                                        
                                        <img src="<?php echo CONF_WEBROOT_URL ?>images/total-lessons.svg" alt="" class="stats__icon">
                                        <h6 class="-txt-uppercase"><?php echo Label::getLabel('LBL_COURSE_ORDERS'); ?></h6>
                                        <h3 class="counter"><?php echo $stats['orders']; ?></h3>
                                        <p><strong><?php echo CourseUtility::formatMoney($stats['amount']); ?></strong> <?php echo Label::getLabel('LBL_NET_AMOUNT');?></p>
                                       
                                        <a class="stats__link" href="<?php echo MyUtility::makeUrl('CourseOrders') ?>" target="_blank"><?php echo Label::getLabel('LBL_VIEW_ORDERS') ?></a>
                                    </div>
                                </div>

                                </li>
                            <?php } ?>
                        </ul>
                        <div>&nbsp;</div>
                        <div class="confirm-action">
                            <a class="btn-primary" onclick="disableCourses();">
                                <?php echo Label::getLabel('LBL_PROCEED_WITH_DEACTIVATION'); ?>
                            </a>
                            <a class="btn-primary btn-primary-bordered" onclick="contactTeam();">
                                <?php echo Label::getLabel('LBL_CONNECT_WITH_TECH_TEAM'); ?>
                            </a>
                        </div>
                         
                       
                    <?php } else { ?>
                        <h3><?php echo Label::getLabel('LBL_ARE_YOU_SURE_YOU_WANT_TO_DEACTIVATE_COURSES?'); ?></h3>
                        <div class="row">
                            <div class="col-md-12">&nbsp;</div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <a class="btn-primary" onclick="disableCourses();">
                                    <?php echo Label::getLabel('LBL_PROCEED_WITH_DEACTIVATION'); ?>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
     
       

</section>