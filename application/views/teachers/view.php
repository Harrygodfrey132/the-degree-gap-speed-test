<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$langId = MyUtility::getSiteLangId();
$websiteName = FatApp::getConfig('CONF_WEBSITE_NAME_' . $langId, FatUtility::VAR_STRING, '');
$bookingDuration = '';
$disabledClass = '';
$bookNowOnClickClick = 'onclick="cart.langSlots(' . $teacher['user_id'] . ',\'\',\'\');"';
$contactClick = 'onclick="threadForm(' . $teacher['user_id'] . ',' . Thread::PRIVATE . ');"';
if ($siteUserId == $teacher['user_id']) {
    $disabledClass = 'disabled';
    $bookNowOnClickClick = '';
    $contactClick = '';
}
$isCourseEnabled = Course::isEnabled();
?>
<section class="section section--profile">
    <div class="container container--fixed">
        <div class="profile-cover">
            <div class="profile-head">
                <div class="detail-wrapper">
                    <div class="profile__media">
                        <div class="avtar avtar--xlarge" data-title="<?php echo CommonHelper::getFirstChar($teacher['user_first_name']); ?>">
                            <?php
                            $img = FatCache::getCachedUrl(MyUtility::makeUrl('Image', 'show', [Afile::TYPE_USER_PROFILE_IMAGE, $teacher['user_id'], Afile::SIZE_MEDIUM]), CONF_DEF_CACHE_TIME, '.' . current(array_reverse(explode(".", $teacher['user_photo']))));
                            echo '<img src="' . $img . '" alt="' . $teacher['user_first_name'] . ' ' . $teacher['user_last_name'] . '" />';
                            ?>
                        </div>
                        <?php if (!empty($teacher['user_online']['show']) || !empty($teacher['user_featured'])) { ?>
                            <div class="avtar-elements">
                                <?php if (!empty($teacher['user_featured'])) { ?>
                                    <div class="margin-right-auto">
                                        <div class="badge-secure is-hover">
                                            <svg class="icon icon--featured" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 208 208">
                                                <g>
                                                    <path d="m106.45,14c.95,0,1.91,0,2.86,0,.6.23,1.18.51,1.79.68,23.61,6.57,47.21,13.13,70.82,19.69,3.79,1.05,5.2,2.72,5.64,6.64,1.54,13.81,2.25,27.66,1.91,41.56-.33,13.31-1.64,26.49-4.75,39.46-2.29,9.54-5.34,18.81-10.79,27.05-14.31,21.61-33.88,36.67-58.08,45.72-7.91,2.96-7.96,2.81-15.94.03-.39-.14-.78-.3-1.16-.45-17.31-6.61-32.31-16.65-45.03-30.12-10.32-10.93-17.83-23.4-21.64-38.06-3.22-12.39-4.96-24.97-5.57-37.73-.76-15.98-.06-31.91,1.74-47.81.38-3.35,2.15-5.36,5.42-6.26,19.32-5.33,38.63-10.7,57.93-16.09,4.97-1.39,9.91-2.86,14.86-4.3Zm-5.62,93.75c-.65-.99-.92-1.62-1.38-2.07-6.22-6.25-12.44-12.5-18.7-18.71-3.05-3.02-6.35-3.01-9.41-.01-1.79,1.75-3.56,3.52-5.3,5.31-2.9,3-2.89,6.29.08,9.27,10.05,10.08,20.12,20.15,30.21,30.2,2.89,2.88,6.27,2.91,9.14.04,16.53-16.5,33.04-33.02,49.54-49.55,2.78-2.79,2.76-6.18.03-9.02-1.57-1.63-3.19-3.21-4.8-4.81-3.78-3.77-6.82-3.79-10.56-.05-12.43,12.42-24.86,24.85-37.28,37.29-.46.46-.79,1.05-1.57,2.12Z" />
                                                </g>
                                            </svg>
                                            <div class="tooltip tooltip--top tooltip--round bg-black no-wrap"><?php echo Label::getLabel('LBL_FEATURED'); ?></div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                if (!empty($teacher['user_online']['show'])) {
                                    ?>
                                    <div class="margin-left-auto">
                                        <span class="status status--<?php echo $teacher['user_online']['class']; ?> is-hover">
                                            <span class="status__badge"></span>
                                            <div class="tooltip tooltip--top tooltip--round bg-black no-wrap"><?php echo $teacher['user_online']['tooltip']; ?></div>
                                        </span>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="profile-detail">
                        <div class="profile-detail__head">
                            <div class="tutor-name">
                                <h4><?php echo $teacher['user_first_name'] . ' ' . $teacher['user_last_name']; ?></h4>
                                <div class="flag">
                                    <?php if ($teacher['user_country_id'] > 0) { ?>
                                        <img src="<?php echo CONF_WEBROOT_FRONTEND . 'flags/' . strtolower($teacher['user_country_code']) . '.svg'; ?>" alt="<?php echo $teacher['user_country_name']; ?>" style="border: 1px solid #000;" />
                                    <?php } ?>
                                </div>
                            </div>
                            <?php if (!empty($teacher['offers'])) { ?>
                                <?php $this->includeTemplate('_partial/offers.php', ['offers' => $teacher['offers']], false); ?>
                            <?php } ?>
                        </div>
                        <div class="profile-detail__body">
                            <div class="info-wrapper">
                                <div class="info-tag location">
                                    <svg class="icon icon--location">
                                        <use xlink:href=" <?php echo CONF_WEBROOT_URL . 'images/sprite.svg#location' ?>"></use>
                                    </svg>
                                    <span class="lacation__name"><?php echo $teacher['user_country_name']; ?></span>
                                </div>
                                <div class="info-tag ratings">
                                    <svg class="icon icon--rating">
                                        <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#rating' ?>"></use>
                                    </svg>
                                    <span class="value"><?php echo $teacher['testat_ratings']; ?></span>
                                    <span class="count"><?php echo $teacher['testat_reviewes'] . ' ' . Label::getLabel('LBL_REVIEW(S)'); ?></span>
                                </div>
                                <div class="info-tag list-count">
                                    <div class="total-count"><span class="value"><?php echo $teacher['testat_students']; ?></span><?php echo Label::getLabel('LBL_Students') ?></div>
                                    <div class="total-count"><span class="value"><?php echo $teacher['testat_lessons'] + $teacher['testat_classes']; ?></span><?php echo Label::getLabel('LBL_SESSIONS'); ?></div>
                                    <?php if ($isCourseEnabled) { ?>
                                    <div class="total-count"><span class="value"><?php echo $teacher['courses']; ?></span><?php echo Label::getLabel('LBL_COURSES'); ?></div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="har-rate"><?php echo Label::getLabel('LBL_TEACHER_PRICING'); ?><b> <?php echo MyUtility::formatMoney($teacher['testat_minprice']); ?> - <?php echo MyUtility::formatMoney($teacher['testat_maxprice']); ?></b></div>
                            <div class="tutor-lang"><b><?php echo Label::getLabel('LBL_TEACHES:'); ?></b> <?php echo $teacher['teacherTeachLanguageName']; ?></div>
                        </div>
                    </div>
                    <div class="detail-actions">
                        <?php
                        $disabledText = 'disabled';
                        $onclick = "";
                        if ($siteUserId != $teacher['user_id']) {
                            $disabledText = '';
                            $onclick = 'onclick="toggleTeacherFavorite(' . $teacher["user_id"] . ', this)"';
                        }
                        ?>
                        <a href="javascript:void(0);" <?php echo $onclick; ?> class="btn btn--bordered color-black <?php echo $disabledText; ?> <?php echo ($teacher['uft_id']) ? 'is--active' : ''; ?>" <?php echo $disabledText; ?>>
                            <svg class="icon icon--heart">
                                <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#heart'; ?>"></use>
                            </svg>
                            <?php echo Label::getLabel('LBL_FAVORITE'); ?>
                        </a>
                        <div class="toggle-dropdown">
                            <a href="#" class="btn btn--bordered color-black toggle-dropdown__link-js">
                                <svg class="icon icon--share">
                                    <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#share'; ?>"></use>
                                </svg>
                                <?php echo Label::getLabel('LBL_Share'); ?>
                            </a>
                            <div class="toggle-dropdown__target toggle-dropdown__target-js">
                                <h6><?php echo Label::getLabel('LBL_SHARE_ON'); ?></h6>
                                <ul class="social--share clearfix">
                                    <li class="social--fb"><a class='st-custom-button' data-network="facebook" displayText='<?php echo Label::getLabel('LBL_FACEBOOK'); ?>' title='<?php echo Label::getLabel('LBL_FACEBOOK'); ?>'><img src="<?php echo CONF_WEBROOT_URL; ?>images/social_01.svg" alt="<?php echo Label::getLabel('LBL_FACEBOOK'); ?>"></a></li>
                                    <li class="social--tw"><a class='st-custom-button' data-network="twitter" displayText='<?php echo Label::getLabel('LBL_TWITTER'); ?>' title='<?php echo Label::getLabel('LBL_TWITTER'); ?>'><img src="<?php echo CONF_WEBROOT_URL; ?>images/social_02.svg" alt="<?php echo Label::getLabel('LBL_TWITTER'); ?>"></a></li>
                                    <li class="social--pt"><a class='st-custom-button' data-network="pinterest" displayText='<?php echo Label::getLabel('LBL_PINTEREST'); ?>' title='<?php echo Label::getLabel('LBL_PINTEREST'); ?>'><img src="<?php echo CONF_WEBROOT_URL; ?>images/social_05.svg" alt="<?php echo Label::getLabel('LBL_PINTEREST'); ?>"></a></li>
                                    <li class="social--mail"><a class='st-custom-button' data-network="email" displayText='<?php echo Label::getLabel('LBL_EMAIL'); ?>' title='<?php echo Label::getLabel('LBL_EMAIL'); ?>'><img src="<?php echo CONF_WEBROOT_URL; ?>images/social_06.svg" alt="<?php echo Label::getLabel('LBL_EMAIL'); ?>"></a></li>
                                </ul>
                            </div>
                        </div>
                        <a href="#lessons-prices" class="color-primary btn--link scroll"><?php Label::getLabel('LBL_VIEW_LESSONS_PACKAGES'); ?></a>
                    </div>
                </div>
            </div>
            <div class="profile-primary">
                <div class="panel-cover">
                    <div class="panel-cover__head panel__head-trigger panel__head-trigger-js">
                        <h3><?php echo Label::getLabel('LBL_About'); ?> <?php echo $teacher['user_first_name'] . ' ' . $teacher['user_last_name']; ?></h3>
                    </div>
                    <div class="panel-cover__body panel__body-target panel__body-target-js" style="display:block;">
                        <div class="content__row">
                            <p><?php echo nl2br($teacher['user_biography']); ?></p>
                        </div>
                        <div class="content__row">
                            <h4><?php echo Label::getLabel('LBL_Speaks'); ?></h4>
                            <p><?php $this->includeTemplate('teachers/_partial/SpeakLanguages.php', $teacher, false); ?></p>
                        </div>
                    </div>
                </div>

                <div class="panel-cover ">
                    <div class="panel-cover__head panel__head-trigger panel__head-trigger-js calendar--trigger-js">
                        <h3><?php echo Label::getLabel('LBL_Pricing') ?></h3>
                    </div>
                    <div class="panel-cover__body panel__body-target panel__body-target-js">
                        <div class="table-md-scroll">
                            <table class="table">
                                <thead>
                                    <tr class="table-controls__row ">
                                        <th class="table-controls__colum first-child">
                                            <?php echo Label::getLabel('LBL_TEACHING_LANGUAGES'); ?>
                                        </th>
                                        <?php foreach ($teacher['user_slots'] as $slot) { ?>
                                            <th class="table-controls__colum duration_15 color1">
                                                <label class="position-relative"><?php echo $slot; ?> <?php echo Label::getLabel('LBL_MINUTES'); ?> </label>
                                            </th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($userLangData as $row) { ?>
                                        <tr class="table-controls__row has-price">
                                            <td class="table-controls__colum first-child"> <?php echo $row['tlang_name']; ?></td>
                                            <?php foreach ($teacher['user_slots'] as $slot) { ?>
                                                <td onclick="cart.langSlots('<?php echo $teacher['user_id']; ?>', <?php echo $row['tlang_id'] ?>, <?php echo $slot ?>)" class="table-controls__colum color1">
                                                    <div id="" class="small-field"><span style="cursor: pointer;"><?php echo MyUtility::formatMoney(MyUtility::slotPrice($row['utlang_price'], $slot)); ?></span></div>
                                                </td>
                                            <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>


                <div class="pricing-panel">
                    <div class="table-controls">

                    </div>
                </div>

                <div class="panel-cover panel--calendar">
                    <div class="panel-cover__head panel__head-trigger panel__head-trigger-js calendar--trigger-js">
                        <h3><?php echo Label::getLabel('LBL_Schedule') ?></h3>
                    </div>
                    <div class="panel-cover__body panel__body-target panel__body-target-js">
                        <div class="calendar-wrapper">
                            <div id="availbility" class="calendar-wrapper__body"></div>
                        </div>
                        <div class="-gap"></div>
                        <div class="note note--blank note--vertical-border">
                            <svg class="icon icon--sound">
                                <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#sound'; ?>"></use>
                            </svg>
                            <p>
                                <b><?php echo Label::getLabel('LBL_Note:') ?></b>
                                <?php echo Label::getLabel('LBL_NOT_FINDING_YOUR_IDEAL_TIME'); ?>
                                <a class="bold-600" href="javascript:void(0)" <?php echo $contactClick; ?>><?php echo Label::getLabel('LBL_Contact'); ?></a>
                                <?php echo Label::getLabel('LBL_REQUEST_A_SLOT_OUTSIDE_OF_THEIR_CURRENT_SCHEDULE'); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php if (count($classes) > 0) { ?>

                    <div class="panel-cover">
                        <div class="panel-cover__head panel__head-trigger panel__head-trigger-js">
                            <h3><?php echo Label::getLabel('LBL_GROUP_CLASSES'); ?></h3>
                        </div>
                        <div class="panel-cover__body panel__body-target panel__body-target-js">
                            <div class="slider author-slider slider--onethird slider-onethird-js">
                                <?php
                                foreach ($classes as $class) {
                                    $classData = ['class' => $class, 'siteUserId' => $siteUserId, 'bookingBefore' => $bookingBefore, 'cardClass' => 'card-class-cover'];
                                    $this->includeTemplate('group-classes/card.php', $classData, false);
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                <?php } ?>
                <div class="panel-cover">
                    <div class="panel-cover__head panel__head-trigger panel__head-trigger-js">
                        <h3><?php echo Label::getLabel('LBL_TEACHING_EXPERTISE'); ?></h3>
                    </div>
                    <?php
                    foreach ($preferencesType as $type => $preference) {
                        if (empty($userPreferences[$type])) {
                            continue;
                        }
                        ?>
                        <div class="panel-cover__body panel__body-target panel__body-target-js">
                            <div class="content-wrapper content--tick">
                                <div class="content__head">
                                    <h4><?php echo $preference; ?></h4>
                                </div>
                                <div class="content__body">
                                    <div class="tick-listing tick-listing--onethird">
                                        <ul>
                                            <?php foreach ($userPreferences[$type] as $preference) { ?>
                                                <li><?php echo $preference['prefer_title']; ?></li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="panel-cover">
                    <div class="panel-cover__head panel__head-trigger panel__head-trigger-js">
                        <h3><?php echo Label::getLabel('LBL_TEACHING_QUALIFICATIONS'); ?></h3>
                    </div>
                    <div class="panel-cover__body panel__body-target panel__body-target-js" id="qualificationsList">
                        <?php
                        foreach ($qualificationType as $type => $name) {
                            if (empty($userQualifications[$type])) {
                                continue;
                            }
                            $first = true;
                            ?>
                            <div class="row row--resume">
                                <?php foreach ($userQualifications[$type] as $qualification) { ?>
                                    <div class="col-xl-4 col-lg-4 col-sm-4">
                                        <?php
                                        if ($first) {
                                            $first = false;
                                            ?>
                                            <h4 class="color-dark"><?php echo $name; ?></h4>
                                        <?php } ?>
                                    </div>
                                    <div class="col-xl-8 col-lg-8 col-sm-8">
                                        <div class="resume-wrapper">
                                            <div class="row">
                                                <div class="col-4 col-sm-4">
                                                    <div class="resume__primary"><b><?php echo $qualification['uqualification_start_year']; ?> - <?php echo $qualification['uqualification_end_year']; ?></b></div>
                                                </div>
                                                <div class="col-7 col-sm-7 offset-1">
                                                    <div class="resume__secondary">
                                                        <b><?php echo $qualification['uqualification_title']; ?></b>
                                                        <p class="-no-margin-bottom"><?php echo $qualification['uqualification_institute_name']; ?></p>
                                                        <p class="-no-margin-bottom"><?php echo $qualification['uqualification_institute_address']; ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <?php if ($teacher['testat_reviewes'] > 0) { ?>
                    <div class="panel-cover">
                        <div class="panel-cover__head panel__head-trigger panel__head-trigger-js">
                            <h3><?php echo Label::getLabel('LBL_REVIEW'); ?></h3>
                        </div>
                        <?php echo $reviewFrm->getFormHtml(); ?>
                        <div class="panel-cover__body panel__body-target panel__body-target-js">
                            <div class="rating-details">
                                <div class="rating__count">
                                    <h1><?php echo FatUtility::convertToType($teacher['testat_ratings'], FatUtility::VAR_FLOAT); ?></h1>
                                </div>
                                <div class="rating__info">
                                    <b><?php echo Label::getLabel('LBL_OVERALL_RATINGS'); ?></b>
                                </div>
                            </div>
                            <div class="reviews-wrapper">
                                <div class="reviews-wrapper__head">
                                    <p id="recordToDisplay"></p>
                                    <div class="review__shorting">
                                        <select name="sorting" onchange="loadReviews('<?php echo $teacher['user_id']; ?>', 1)">
                                            <?php $sortArr = RatingReview::getSortTypes(); ?>
                                            <?php foreach ($sortArr as $key => $value) { ?>
                                                <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="listing-reviews" class="reviews-wrapper__body"></div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <?php if ($isCourseEnabled && $moreCourses) { ?>
                    <div class="panel-cover">
                        <div class="panel-cover__head panel__head-trigger panel__head-trigger-js">
                            <h3>
                                <?php
                                echo Label::getLabel('LBL_COURSES');
                                ?>
                            </h3>
                        </div>
                        <div class="panel-cover__body panel__body-target panel__body-target-js">
                            <?php echo $this->includeTemplate('teachers/courses.php', [
                                'moreCourses' => $moreCourses,
                                'checkoutForm' => $checkoutForm,
                                'siteLangId' => $siteLangId,
                                'siteUserId' => $siteUserId,
                            ]); ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="profile-secondary">

                <?php if (!empty(MyUtility::validateYoutubeUrl($teacher['user_video_link']))) { ?>
                    <div class="dummy-video">
                        <div class="video-media ratio ratio--16by9">
                            <iframe width="100%" height="100%" src="<?php echo MyUtility::validateYoutubeUrl($teacher['user_video_link']); ?>" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                        </div>
                    </div>
                    <div class="-gap"></div>
                    <?php
                }
                ?>

                <div class="right-panel">

                    <div class="box box--book">
                        <div class="book__actions">
                            <a href="javascript:void(0);" class="btn btn--primary btn--xlarge btn--block color-white <?php echo $disabledClass; ?>" <?php echo $bookNowOnClickClick; ?>><?php echo Label::getLabel('LBL_Book_Now'); ?></a>
                            <a href="javascript:void(0);" <?php echo $contactClick; ?> class="btn btn--bordered btn--xlarge btn--block btn--contact color-primary <?php echo $disabledClass; ?>">
                                <svg class="icon icon--envelope">
                                    <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#envelope'; ?>"></use>
                                </svg>
                                <?php echo Label::getLabel('LBL_CONTACT'); ?>
                            </a>
                            <a href="#availbility" onclick="viewFullAvailbility()" class="color-primary btn--link scroll"><?php echo Label::getLabel('LBL_VIEW_FULL_AVAILBILITY'); ?></a>
                            <div class="-gap"></div>
                            <div class="-gap"></div>
                            <?php
                            if ($freeTrialEnabled) {
                                $btnText = "LBL_YOU_ALREADY_HAVE_AVAILED_THE_TRIAL";
                                $onclick = "";
                                $btnClass = "btn-secondary";
                                $disabledText = "disabled";
                                if (!$isFreeTrailAvailed) {
                                    $disabledText = "";
                                    $onclick = "onclick=\"cart.trailCalendar('" . $teacher['user_id'] . "')\"";
                                    $btnClass = 'btn-primary';
                                    $btnText = "LBL_BOOK_FREE_TRIAL";
                                }
                                if ($siteUserId == $teacher['user_id']) {
                                    $onclick = "";
                                    $disabledText = "disabled";
                                }
                                ?>
                                <a href="javascript:void(0);" <?php echo $onclick; ?> class="btn btn--secondary btn--trial btn--block color-white <?php echo $btnClass . ' ' . $disabledText; ?> " <?php echo $disabledText; ?>>
                                    <span><?php echo Label::getLabel($btnText); ?></span>
                                </a>
                                <p><?php echo Label::getLabel('LBL_TRIAL_LESSON_ONE_TIME'); ?></p>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script type="text/javascript">
    $(document).ready(function () {
        viewFullAvailbility = function () {
            if ($(window).width() < 768) {
                if (!$('.calendar--trigger-js').hasClass('is-active')) {
                    $('.calendar--trigger-js').click();
                }
            }
        };
        viewCalendar(<?php echo $teacher['user_id'] . ', "paid"'; ?>);
        $('.panel__head-trigger-js').click(function () {
            if ($(this).hasClass('is-active')) {
                $(this).removeClass('is-active');
                $(this).siblings('.panel__body-target-js').slideUp();
                return false;
            }
            $('.panel__head-trigger-js').removeClass('is-active');
            $(this).addClass("is-active");
            $('.panel__body-target-js').slideUp();
            $(this).siblings('.panel__body-target-js').slideDown();
            $('.slider-onethird-js').slick('reinit');
            if ($(this).hasClass('calendar--trigger-js')) {
                window.viewOnlyCal.render();
            }
        });
<?php if ($teacher['testat_reviewes'] > 0) { ?>
            loadReviews('<?php echo $teacher['user_id']; ?>', 1);
<?php } ?>
    });
</script>
<?php echo $this->includeTemplate('_partial/shareThisScript.php'); ?>