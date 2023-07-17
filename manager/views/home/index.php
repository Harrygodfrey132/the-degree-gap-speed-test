<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<script src="https://www.google.com/jsapi"></script>
<!--main panel start here-->
<?php $durationType = MyDate::getDurationTypesArr(); ?>
<?php $isCourseEnabled = Course::isEnabled(); ?>
<?php $class = ($isCourseEnabled) ? '' : '' ?>
<main class="main is-dashboard">
    <div class="container container-fluid">
        <div class="grid-layout">
            <div class="grid-layout__item">
                <div class="row">
                    <div class="col-md-6">
                        <div class="<?php echo $class; ?>">
                            <div class="stats stats-bg-1">
                                <span class="stats__icon">
                                    <img src="<?php echo CONF_WEBROOT_URL ?>images/lesson-revenue.svg" alt="">
                                </span>
                                <div class="stats__content">
                                    <h6><?php echo Label::getLabel('LBL_LESSONS_REVENUE'); ?></h6>
                                    <h3 class="counter" data-currency="1"><?php echo MyUtility::formatMoney($stats['ALL_LESSONS_REVENUE'] ?? 0); ?></h3>
                                    <p><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo MyUtility::formatMoney($stats['TM_LESSONS_REVENUE'] ?? 0); ?></strong></p>
                                    <?php if ($objPrivilege->canViewLessonsOrders(true)) { ?>
                                        <a href="<?php echo MyUtility::makeUrl('Lessons'); ?>" class="stats__link"></a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="<?php echo $class; ?>">
                            <div class="card">
                                <div class="card-head">
                                    <div class="card-head-label">
                                        <h2 class="card-head-caption">Lessons Overview</h2>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="stats__row">
                                        <h6><?php echo Label::getLabel('LBL_TOTAL_LESSONS'); ?></h6>
                                        <h3 class="counter" data-currency="0"><?php echo $stats['ALL_LESSONS_TOTAL'] ?? 0; ?></h3>
                                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_LESSONS_TOTAL'] ?? 0; ?></strong></p>
                                        <?php if ($objPrivilege->canViewLessonsOrders(true)) { ?>
                                            <a href="<?php echo MyUtility::makeUrl('Lessons') . '?order_payment_status=' . Order::ISPAID; ?>" class="stats__link"></a>
                                        <?php } ?>
                                    </div>
                                    <div class="stats__row">
                                        <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_COMPLETED_LESSONS'); ?></h6>
                                        <h3 class="counter" data-currency="0"><?php echo $stats['ALL_COMPLETED_LESSONS'] ?? 0; ?></h3>
                                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_COMPLETED_LESSONS'] ?? 0; ?></strong></p>
                                        <?php if ($objPrivilege->canViewLessonsOrders(true)) { ?>
                                            <a href="<?php echo MyUtility::makeUrl('Lessons') . '?order_payment_status=' . Order::ISPAID . '&ordles_status=' . Lesson::COMPLETED; ?>" class="stats__link"></a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="<?php echo $class; ?>">
                            <div class="stats stats-bg-2">
                                <span class="stats__icon">
                                    <img src="<?php echo CONF_WEBROOT_URL ?>images/class-revenue.svg" alt="">
                                </span>
                                <div class="stats__content">
                                    <h6><?php echo Label::getLabel('LBL_CLASSES_REVENUE'); ?></h6>
                                    <h3 class="counter" data-currency="1"><?php echo MyUtility::formatMoney($stats['ALL_CLASSES_REVENUE'] ?? 0); ?></h3>
                                    <p><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo MyUtility::formatMoney($stats['TM_CLASSES_REVENUE'] ?? 0); ?></strong></p>
                                    <?php if ($objPrivilege->canViewClassesOrders(true)) { ?>
                                        <a href="<?php echo MyUtility::makeUrl('Classes'); ?>" class="stats__link"></a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid-layout__item">
                <?php if ($isCourseEnabled) { ?>
                    <div class="stats  stats-bg-3">
                        <span class="stats__icon">
                            <img src="<?php echo CONF_WEBROOT_URL ?>images/courses-revenue.svg" alt="">
                        </span>
                        <div class="stats__content">
                            <h6><?php echo Label::getLabel('LBL_COURSES_REVENUE'); ?></h6>
                            <h3 class="counter" data-currency="1"><?php echo MyUtility::formatMoney($stats['ALL_COURSES_REVENUE'] ?? 0); ?></h3>
                            <p><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo MyUtility::formatMoney($stats['TM_COURSES_REVENUE'] ?? 0); ?></strong></p>
                            <?php if ($objPrivilege->canViewCourses(true)) { ?>
                                <a href="<?php echo MyUtility::makeUrl('CourseOrders'); ?>" class="stats__link"></a>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="grid-layout__item"></div>
            <div class="grid-layout__item"></div>
        </div>

        <div class="row">

            <div class="<?php echo $class; ?>">
                <div class="stats">
                    <span class="stats__icon">
                        <img src="<?php echo CONF_WEBROOT_URL ?>images/reve-3.svg" alt="">
                    </span>
                    <div class="stats__content">
                        <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_ADMIN_EARNINGS'); ?></h6>
                        <h3 class="counter" data-currency="1"><?php echo MyUtility::formatMoney($stats['ALL_ADMIN_EARNINGS'] ?? 0); ?></h3>
                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo MyUtility::formatMoney($stats['TM_ADMIN_EARNINGS'] ?? 0); ?></strong></p>
                        <?php if ($objPrivilege->canViewSettlementsReport(true)) { ?>
                            <a href="<?php echo MyUtility::makeUrl('AdminEarnings'); ?>" class="stats__link"></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="<?php echo $class; ?>">
                <div class="stats">
                    <span class="stats__icon">
                        <img src="<?php echo CONF_WEBROOT_URL ?>images/total-classes.svg" alt="">
                    </span>
                    <div class="stats__content">
                        <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_TOTAL_CLASSES'); ?></h6>
                        <h3 class="counter" data-currency="0"><?php echo $stats['ALL_CLASSES_TOTAL'] ?? 0; ?></h3>
                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_CLASSES_TOTAL'] ?? 0; ?></strong></p>
                        <?php if ($objPrivilege->canViewGroupClasses(true)) { ?>
                            <a href="<?php echo MyUtility::makeUrl('GroupClasses'); ?>" class="stats__link"></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php if ($isCourseEnabled) { ?>
                <div class="col-xl-3 col-md-6">
                    <div class="stats">
                        <span class="stats__icon">
                            <img src="<?php echo CONF_WEBROOT_URL ?>images/total-classes.svg" alt="">
                        </span>
                        <div class="stats__content">
                            <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_TOTAL_COURSES'); ?></h6>
                            <h3 class="counter" data-currency="0"><?php echo $stats['ALL_COURSES_TOTAL'] ?? 0; ?></h3>
                            <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_COURSES_TOTAL'] ?? 0; ?></strong></p>
                            <?php if ($objPrivilege->canViewCourses(true)) { ?>
                                <a href="<?php echo MyUtility::makeUrl('Courses'); ?>" class="stats__link"></a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>
        <div class="row">
            <div class="<?php echo $class; ?>">
                <div class="stats">
                    <span class="stats__icon">
                        <img src="<?php echo CONF_WEBROOT_URL ?>images/cancelled.svg" alt="">
                    </span>
                    <div class="stats__content">
                        <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_CANCELLED_LESSONS'); ?></h6>
                        <h3 class="counter" data-currency="0"><?php echo $stats['ALL_CANCELLED_LESSONS'] ?? 0; ?></h3>
                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_CANCELLED_LESSONS'] ?? 0; ?></strong></p>
                        <?php if ($objPrivilege->canViewLessonsOrders(true)) { ?>
                            <a href="<?php echo MyUtility::makeUrl('Lessons') . '?order_payment_status=' . Order::ISPAID . '&ordles_status=' . Lesson::CANCELLED; ?>" class="stats__link"></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="<?php echo $class; ?>">
                <div class="stats">
                    <span class="stats__icon">
                        <img src="<?php echo CONF_WEBROOT_URL ?>images/cancelled.svg" alt="">
                    </span>
                    <div class="stats__content">
                        <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_CANCELLED_CLASSES'); ?></h6>
                        <h3 class="counter" data-currency="0"><?php echo $stats['ALL_CANCELLED_CLASSES'] ?? 0; ?></h3>
                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_CANCELLED_CLASSES'] ?? 0; ?></strong></p>
                        <?php if ($objPrivilege->canViewGroupClasses(true)) { ?>
                            <a href="<?php echo MyUtility::makeUrl('GroupClasses') . '?grpcls_status=' . GroupClass::CANCELLED; ?>" class="stats__link"></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php if ($isCourseEnabled) { ?>
                <div class="col-xl-3 col-md-6">
                    <div class="stats">
                        <span class="stats__icon">
                            <img src="<?php echo CONF_WEBROOT_URL ?>images/cancelled.svg" alt="">
                        </span>
                        <div class="stats__content">
                            <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_REFUNDED_COURSES'); ?></h6>
                            <h3 class="counter" data-currency="0"><?php echo $stats['ALL_REFUNDED_COURSES'] ?? 0; ?></h3>
                            <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_REFUNDED_COURSES'] ?? 0; ?></strong></p>
                            <?php if ($objPrivilege->canViewCourses(true)) { ?>
                                <a href="<?php echo MyUtility::makeUrl('CourseRefundRequests') . '?corere_status=' . Course::REFUND_APPROVED; ?>" class="stats__link"></a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <div class="<?php echo $class; ?>">
                <div class="stats">
                    <span class="stats__icon">
                        <img src="<?php echo CONF_WEBROOT_URL ?>images/completed-classes.svg" alt="">
                    </span>
                    <div class="stats__content">
                        <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_COMPLETED_CLASSES'); ?></h6>
                        <h3 class="counter" data-currency="0"><?php echo $stats['ALL_COMPLETED_CLASSES'] ?? 0; ?></h3>
                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_COMPLETED_CLASSES'] ?? 0; ?></strong></p>
                        <?php if ($objPrivilege->canViewGroupClasses(true)) { ?>
                            <a href="<?php echo MyUtility::makeUrl('GroupClasses') . '?grpcls_status=' . GroupClass::COMPLETED; ?>" class="stats__link"></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="stats">
                    <span class="stats__icon">
                        <img src="<?php echo CONF_WEBROOT_URL ?>images/un-scheduled.svg" alt="">
                    </span>
                    <div class="stats__content">
                        <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_UNSCHEDULED_LESSONS'); ?></h6>
                        <h3 class="counter" data-currency="0"><?php echo $stats['ALL_UNSCHEDULE_LESSONS'] ?? 0; ?></h3>
                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_UNSCHEDULE_LESSONS'] ?? 0; ?></strong></p>
                        <?php if ($objPrivilege->canViewLessonsOrders(true)) { ?>
                            <a href="<?php echo MyUtility::makeUrl('Lessons') . '?order_payment_status=' . Order::ISPAID . '&ordles_status=' . Lesson::UNSCHEDULED; ?>" class="stats__link"></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stats">
                    <span class="stats__icon">
                        <img src="<?php echo CONF_WEBROOT_URL ?>images/users.svg" alt="">
                    </span>
                    <div class="stats__content">
                        <h6 class="text-uppercase"><?php echo Label::getLabel('LBL_TOTAL_USERS'); ?></h6>
                        <h3 class="counter" data-currency="0"><?php echo $stats['ALL_USERS_TOTAL'] ?? 0; ?></h3>
                        <p class="pb-0"><?php echo Label::getLabel('LBL_THIS_MONTH'); ?> <strong><?php echo $stats['TM_USERS_TOTAL'] ?? 0; ?></strong></p>
                        <?php if ($objPrivilege->canViewUsers(true)) { ?>
                            <a href="<?php echo MyUtility::makeUrl('Users'); ?>" class="stats__link"></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-head">
                <div class="card-head-label">
                    <h3 class="card-head-caption"><?php echo Label::getLabel('LBL_STATISTICS'); ?></h3>
                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav--floated -clearfix theme--hovercolor statistics-nav-js">
                    <li><a class="active" rel="tabs_1" data-chart="true" href="javascript:void(0)"><?php echo Label::getLabel('LBL_COMMISSION_FROM_LESSONS'); ?></a></li>
                    <li><a rel="tabs_2" data-chart="true" href="javascript:void(0)"><?php echo Label::getLabel('LBL_COMMISSION_FROM_CLASSES'); ?></a></li>
                    <?php if ($isCourseEnabled) { ?>
                        <li><a rel="tabs_3" data-chart="true" href="javascript:void(0)"><?php echo Label::getLabel('LBL_COMMISSION_FROM_COURSES'); ?></a></li>
                    <?php } ?>
                    <li><a rel="tabs_4" data-chart="true" href="javascript:void(0)"><?php echo Label::getLabel('LBL_TOTAL_SIGN_UPS'); ?></a></li>
                </ul>
                <div class="tabs-wrap statistics-tab-js">
                    <div id="tabs_1" class="tabs_panel" style="width:100%;height:100%">
                        <div id="lessonEarning--js" class="ct-chart ct-perfect-fourth graph--sales"></div>
                    </div>
                    <div id="tabs_2" class="tabs_panel" style="width:100%;height:100%">
                        <div id="classEarning--js" class="ct-chart ct-perfect-fourth graph--sales"></div>
                    </div>
                    <?php if ($isCourseEnabled) { ?>
                        <div id="tabs_3" class="tabs_panel" style="width:100%;height:100%">
                            <div id="courseEarning--js" class="ct-chart ct-perfect-fourth graph--sales"></div>
                        </div>
                    <?php } ?>
                    <div id="tabs_4" class="tabs_panel" style="width:100%;height:100%">
                        <div id="userSignups--js" class="ct-chart ct-perfect-fourth graph--sales"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-head">
                        <div class="card-head-label">
                            <h3 class="card-head-caption"><?php echo Label::getLabel('LBL_ANALYTICS_EVENT_MEASUREMENTS'); ?></h3>
                        </div>
                        <div class="card-head-toolbar">
                            <div class="dropdown">
                                <button type="button" class="btn btn-gray btn-icon dropdown-toggle dropdownBtnJs" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true"> All </button>
                                <div class="nav nav-tabs navTabsJs dropdown-menu dropdown-menu-right dropdown-menu-anim" role="tablist" data-popper-placement="bottom-start">
                                    <ul>
                                        <?php
                                        foreach ($durationType as $key => $value) {
                                            $datetime = MyDate::getStartEndDate($key);
                                            $days = ($key == MyDate::TYPE_ALL) ? 0 : 1;
                                            $datetime['startDate'] = date('Y-m-d', strtotime($datetime['startDate']));
                                            $datetime['endDate'] = date('Y-m-d', strtotime($datetime['endDate'] . ' -' . $days . ' day'));
                                        ?>
                                            <li><a class="dropdown-item" href="javascript:void(0);" onClick="getEventMeasurements('<?php echo $key; ?>', '<?php echo $value; ?>')"><?php echo $value; ?> (<span> <?php echo $datetime['startDate'] . ' - ' . $datetime['endDate'] ?>)</span></a> </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="scrollbar scrollbar-js analytics-event-measurements"></div>
                        <div class="analytic-event-chart"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-head">
                        <div class="card-head-label">
                            <h3 class="card-head-caption"><?php echo Label::getLabel('LBL_ANALYTICS_TRAFFIC_ACQUITIONS'); ?></h3>
                        </div>
                        <div class="card-head-toolbar">
                            <div class="dropdown">
                                <button type="button" class="btn btn-gray btn-icon dropdown-toggle dropdownBtnJs" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true"> All </button>
                                <div class="nav nav-tabs navTabsJs dropdown-menu dropdown-menu-right dropdown-menu-anim" role="tablist" data-popper-placement="bottom-start">
                                    <ul>
                                        <?php
                                        foreach ($durationType as $key => $value) {
                                            $datetime = MyDate::getStartEndDate($key);
                                            $days = ($key == MyDate::TYPE_ALL) ? 0 : 1;
                                            $datetime['startDate'] = date('Y-m-d', strtotime($datetime['startDate']));
                                            $datetime['endDate'] = date('Y-m-d', strtotime($datetime['endDate'] . ' -' . $days . ' day'));
                                        ?>
                                            <li><a class="dropdown-item" href="javascript:void(0);" onClick="getTrafficAcquitions('<?php echo $key; ?>', '<?php echo $value; ?>')"><?php echo $value; ?> (<span> <?php echo $datetime['startDate'] . ' - ' . $datetime['endDate'] ?>)</span></a> </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="scrollbar scrollbar-js analytics-traffic--acquitions"></div>
                        <div class="analytic-traffic-chart"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <?php $class = ($isCourseEnabled) ? 'col-xl-4 col-lg-6' : 'col-xl-4 col-lg-6' ?>
            <div class="<?php echo $class; ?>">
                <div class="card">
                    <div class="card-head">
                        <div class="card-head-label">
                            <h2 class="card-head-caption"><?php echo Label::getLabel('LBL_TOP_CLASS_LANGUAGES') . ' (<span class="languageDurationType-js">' . $durationType[MyDate::TYPE_ALL] . '</span>)'; ?></h2>
                        </div>
                        <div class="card-head-toolbar">
                            <div class="dropdown">
                                <button type="button" class="btn btn-gray btn-icon dropdown-toggle dropdownBtnJs" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true"> All </button>
                                <div class="nav nav-tabs navTabsJs dropdown-menu dropdown-menu-right dropdown-menu-anim" role="tablist" data-popper-placement="bottom-start">
                                    <ul>
                                        <?php
                                        foreach ($durationType as $key => $value) {
                                            $datetime = MyDate::getStartEndDate($key);
                                            $days = ($key == MyDate::TYPE_ALL) ? 0 : 1;
                                            $datetime['startDate'] = date('Y-m-d', strtotime($datetime['startDate']));
                                            $datetime['endDate'] = date('Y-m-d', strtotime($datetime['endDate'] . ' -' . $days . ' day'));
                                        ?>
                                            <li><a class="dropdown-item" href="javascript:void(0);" onClick="getTopClassLanguage('<?php echo $key; ?>', '<?php echo $value; ?>')"><?php echo $value; ?> (<span> <?php echo $datetime['startDate'] . ' - ' . $datetime['endDate'] ?>)</span></a> </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-table">
                        <div class="scrollbar">
                            <ul class="list list--table topClassLanguage"></ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="<?php echo $class; ?>">
                <div class="card">
                    <div class="card-head">
                        <div class="card-head-label">
                            <h3 class="card-head-caption"><?php echo Label::getLabel('LBL_TOP_LESSON_LANGUAGES') . ' (<span class="languageDurationType-js2">' . $durationType[MyDate::TYPE_ALL] . '</span>)'; ?></h3>
                        </div>
                        <div class="card-head-toolbar">
                            <div class="dropdown">
                                <button type="button" class="btn btn-gray btn-icon dropdown-toggle dropdownBtnJs" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true"> All </button>
                                <div class="nav nav-tabs navTabsJs dropdown-menu dropdown-menu-right dropdown-menu-anim" role="tablist" data-popper-placement="bottom-start">
                                    <ul>
                                        <?php
                                        foreach ($durationType as $key => $value) {
                                            $datetime = MyDate::getStartEndDate($key);
                                            $days = ($key == MyDate::TYPE_ALL) ? 0 : 1;
                                            $datetime['startDate'] = date('Y-m-d', strtotime($datetime['startDate']));
                                            $datetime['endDate'] = date('Y-m-d', strtotime($datetime['endDate'] . ' -' . $days . ' day'));
                                        ?>
                                            <li><a class="dropdown-item" href="javascript:void(0);" onClick="getTopLessonLanguage('<?php echo $key; ?>', '<?php echo $value; ?>')"><?php echo $value; ?> (<span> <?php echo $datetime['startDate'] . ' - ' . $datetime['endDate'] ?>)</span></a> </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-table">
                        <div class="scrollbar">
                            <ul class="list list--table topLessonLanguage"></ul>
                        </div>
                    </div>
                </div>
            </div>
            <?php if ($isCourseEnabled) { ?>
                <div class="col-xl-4 col-lg-6">
                    <div class="card card-height">
                        <div class="card-head">
                            <div class="card-head-label">
                                <h3 class="card-head-caption"><?php echo Label::getLabel('LBL_TOP_COURSE_CATEGORIES') . ' (<span class="crsCatgDurationType-js2">' . $durationType[MyDate::TYPE_ALL] . '</span>)'; ?></h3>
                            </div>
                            <div class="card-head-toolbar">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-gray btn-icon dropdown-toggle dropdownBtnJs" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true"> All </button>
                                    <div class="nav nav-tabs navTabsJs dropdown-menu dropdown-menu-right dropdown-menu-anim" role="tablist" data-popper-placement="bottom-start">
                                        <ul>
                                            <?php
                                            foreach ($durationType as $key => $value) {
                                                $datetime = MyDate::getStartEndDate($key);
                                                $days = ($key == MyDate::TYPE_ALL) ? 0 : 1;
                                                $datetime['startDate'] = date('Y-m-d', strtotime($datetime['startDate']));
                                                $datetime['endDate'] = date('Y-m-d', strtotime($datetime['endDate'] . ' -' . $days . ' day'));
                                            ?>
                                                <li><a class="dropdown-item" href="javascript:void(0);" onClick="getTopCourseCategories('<?php echo $key; ?>', '<?php echo $value; ?>')"><?php echo $value; ?> (<span> <?php echo $datetime['startDate'] . ' - ' . $datetime['endDate'] ?>)</span></a> </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-table">
                            <div class="scrollbar">
                                <ul class="list list--table topCourseCategories"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>
</main>
<script>
    var w = $('.tabs-wrap').width();
    google.load('visualization', '1', {
        'packages': ['corechart', 'bar']
    });
</script>