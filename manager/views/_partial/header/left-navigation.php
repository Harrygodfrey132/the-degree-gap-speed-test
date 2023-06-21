<?php $adminLoggedId = AdminAuth::getLoggedAdminId(); ?>
<?php $isCourseEnabled = Course::isEnabled(); ?>
<sidebar class="sidebar sidebar-hoverable" id="sidebar" data-close-on-click-outside="sidebar">
    <div class="sidebar-logo">
        <button class="sidebar-toggle sidebarOpenerBtnJs " type="button" title="">
            <span class="sidebar-toggle-icon"><span class="toggle-line"></span></span>
        </button>
        <a href="<?php echo MyUtility::makeUrl('home'); ?>"><?php echo MyUtility::getLogo(); ?></a>
    </div>
    <div class="sidebar-menu sidebarMenuJs" id="sidebar-menu">
        <ul class="menu" id="sidebarNavLinks">
            <!--Dashboard-->
            <?php if ($objPrivilege->canViewAdminDashboard(true)) { ?>
                <li class="menu-item">
                    <a class="menu-section navLinkJs" href="<?php echo MyUtility::makeUrl(); ?>">
                        <span class="menu-icon">
                            <svg class="svg " width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-dashboard">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_DASHBOARD'); ?></span>
                    </a>
                </li>
            <?php } ?>
            <?php
            if (
                $objPrivilege->canViewUsers(true) || $objPrivilege->canViewTeacherRequests(true) || $objPrivilege->canViewWithdrawRequests(true) ||
                $objPrivilege->canViewTeacherReviews(true) || $objPrivilege->canViewGdprRequests(true) || $objPrivilege->canViewAdminUsers(true)
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#manage-user" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_MANAGE_USERS'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="manage-user" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewUsers(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Users'); ?>"><?php echo Label::getLabel('LBL_USERS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewTeacherRequests(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('TeacherRequests'); ?>"><?php echo Label::getLabel('LBL_TEACHER_REQUESTS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewWithdrawRequests(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('WithdrawRequests'); ?>"><?php echo Label::getLabel('LBL_WITHDRAW_REQUESTS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewTeacherReviews(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('RatingReviews'); ?>"><?php echo Label::getLabel('LBL_TEACHER_REVIEWS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewGdprRequests(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('GdprRequests') ?>"><?php echo Label::getLabel('LBL_GDPR_REQUESTS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewAdminUsers(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('AdminUsers') ?>"><?php echo Label::getLabel('LBL_Manage_Admins'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php }
            if ($objPrivilege->canViewGroupClasses(true) || $objPrivilege->canViewPackageClasses(true)) { ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#group-classes" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_GROUP_CLASSES'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="group-classes" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewGroupClasses(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('GroupClasses'); ?>"><?php echo Label::getLabel('LBL_GROUP_CLASSES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewPackageClasses(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('PackageClasses'); ?>"><?php echo Label::getLabel('LBL_PACKAGE_CLASSES'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <?php
            if (
                $isCourseEnabled && ($objPrivilege->canViewCourses(true) ||
                    $objPrivilege->canViewCategories(true) ||
                    $objPrivilege->canViewCourseRequests(true) ||
                    $objPrivilege->canViewCertificates(true) ||
                    $objPrivilege->canViewCourseRefundRequests(true) ||
                    $objPrivilege->canViewCourseLanguage(true) ||
                    $objPrivilege->canViewCourseReviews(true)
                )
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#manage-courses" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_MANAGE_COURSES'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="manage-courses" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewCourseLanguage(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('CourseLanguages'); ?>"><?php echo Label::getLabel('LBL_COURSE_LANGUAGES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCategories(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Categories'); ?>"><?php echo Label::getLabel('LBL_CATEGORIES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCourses(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Courses'); ?>"><?php echo Label::getLabel('LBL_COURSES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCourseRequests(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('CourseRequests'); ?>"><?php echo Label::getLabel('LBL_APPROVAL_REQUESTS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCertificates(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Certificates'); ?>"><?php echo Label::getLabel('LBL_CERTIFICATES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCourseReviews(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('RatingReviews', 'index', [AppConstant::COURSE]); ?>"><?php echo Label::getLabel('LBL_COURSE_REVIEWS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCourseRefundRequests(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('CourseRefundRequests'); ?>"><?php echo Label::getLabel('LBL_REFUND_REQUESTS'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php
            }
            if (
                $objPrivilege->canViewOrders(true) || $objPrivilege->canViewLessonsOrders(true) ||
                $objPrivilege->canViewPackagesOrders(true) || $objPrivilege->canViewClassesOrders(true) ||
                $objPrivilege->canViewWalletOrders(true) || $objPrivilege->canViewGiftcardOrders(true) ||
                $objPrivilege->canViewSubscriptionOrders(true) || $objPrivilege->canViewCoursesOrders(true)
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#manage-orders" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_MANAGE_ORDERS'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="manage-orders" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewOrders(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Orders'); ?>"><?php echo Label::getLabel('LBL_ALL_ORDERS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewLessonsOrders(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Lessons'); ?>"><?php echo Label::getLabel('LBL_LESSONS_ORDERS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewSubscriptionOrders(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Subscriptions'); ?>"><?php echo Label::getLabel('LBL_SUBSCRIPTIONS_ORDERS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewClassesOrders(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Classes'); ?>"><?php echo Label::getLabel('LBL_CLASSES_ORDERS'); ?></a></li>
                            <?php }
                            if ($isCourseEnabled && $objPrivilege->canViewCoursesOrders(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('CourseOrders'); ?>"><?php echo Label::getLabel('LBL_COURSE_ORDERS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewPackagesOrders(true)) { ?>
                                <li><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Packages'); ?>"><?php echo Label::getLabel('LBL_PACKAGES_ORDERS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewGiftcardOrders(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Giftcards'); ?>"><?php echo Label::getLabel('LBL_GIFTCARD_ORDERS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewWalletOrders(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Wallet'); ?>"><?php echo Label::getLabel('LBL_WALLET_RECHARGE_ORDERS'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php }
            if ($objPrivilege->canViewIssuesReported(true)) { ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#issue-reported" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_ISSUES_REPORTED'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="issue-reported" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ReportedIssues', 'escalated'); ?>"><?php echo Label::getLabel('LBL_ESCALATED_ISSUES'); ?></a></li>
                            <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ReportedIssues'); ?>"><?php echo Label::getLabel('LBL_ALL_REPORTED_ISSUES'); ?></a></li>
                        </ul>
                    </div>
                </li>
            <?php
            }
            if (
                $objPrivilege->canViewPreferences(true) || $objPrivilege->canViewSpeakLanguage(true) ||
                $objPrivilege->canViewTeachLanguage(true) || $objPrivilege->canViewIssueReportOptions(true)
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#teacher-preferences" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_Teacher_Preferences'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="teacher-preferences" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewPreferences(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('preferences', 'index', [1]); ?>"><?php echo Label::getLabel('LBL_ACCENTS'); ?></a></li>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('preferences', 'index', [2]); ?>"><?php echo Label::getLabel('LBL_TEACHES_LEVEL'); ?></a></li>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('preferences', 'index', [3]); ?>"><?php echo Label::getLabel('LBL_LEARNERS_AGES'); ?></a></li>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('preferences', 'index', [4]); ?>"><?php echo Label::getLabel('LBL_LESSONS_INCLUDE'); ?></a></li>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('preferences', 'index', [6]); ?>"><?php echo Label::getLabel('LBL_TEST_PREPARATION'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewSpeakLanguage(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('SpeakLanguage'); ?>"><?php echo Label::getLabel('LBL_SPOKEN_LANGUAGE'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewTeachLanguage(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('TeachLanguage'); ?>"><?php echo Label::getLabel('LBL_TEACHING_LANGUAGE'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewIssueReportOptions(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('issueReportOptions'); ?>"><?php echo Label::getLabel('LBL_ISSUE_REPORT_OPTIONS'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>
            <!--CMS[-->
            <?php
            if (
                $objPrivilege->canViewSlides(true) || $objPrivilege->canViewContentPages(true) ||
                $objPrivilege->canViewContentBlocks(true) || $objPrivilege->canViewNavigationManagement(true) ||
                $objPrivilege->canViewCountries(true) || $objPrivilege->canViewBibleContent(true) ||
                $objPrivilege->canViewTestimonial(true) || $objPrivilege->canViewLanguageLabel(true) ||
                $objPrivilege->canViewFaqCategory(true) || $objPrivilege->canViewFaq(true) || $objPrivilege->canViewEmailTemplates(true)
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#manage-cms" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_MANAGE_CMS'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="manage-cms" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewSlides(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('slides'); ?>"><?php echo Label::getLabel('LBL_HOMEPAGE_SLIDES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewContentPages(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ContentPages'); ?>"><?php echo Label::getLabel('LBL_CONTENT_PAGES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewContentBlocks(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ContentBlock'); ?>"><?php echo Label::getLabel('LBL_CONTENT_BLOCKS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewNavigationManagement(true)) { ?>
                                <li><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Navigations'); ?>"><?php echo Label::getLabel('LBL_NAVIGATION'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCountries(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Countries'); ?>"><?php echo Label::getLabel('LBL_COUNTRIES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewBibleContent(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('BibleContent'); ?>"><?php echo Label::getLabel('LBL_BIBLE_CONTENT'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewTestimonial(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Testimonials'); ?>"><?php echo Label::getLabel('LBL_TESTIMONIALS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewLanguageLabel(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Label'); ?>"><?php echo Label::getLabel('LBL_LANGUAGE_LABEL'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewFaqCategory(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('FaqCategories'); ?>"><?php echo Label::getLabel('LBL_FAQ_CATEGORIES'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewFaq(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('faq'); ?>"><?php echo Label::getLabel('LBL_MANAGE_FAQS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewEmailTemplates(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('EmailTemplates'); ?>"><?php echo Label::getLabel('LBL_EMAIL_TEMPLATES'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>
            <!-- ] -->
            <!--Settings-->
            <?php
            if (
                $objPrivilege->canViewGeneralSettings(true) || $objPrivilege->canViewPaymentMethods(true) ||
                $objPrivilege->canViewSocialPlatforms(true) || $objPrivilege->canViewDiscountCoupons(true) ||
                $objPrivilege->canViewCurrencyManagement(true) || $objPrivilege->canViewCommissionSettings(true) ||
                $objPrivilege->canViewThemeManagement(true)
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#manage-setting" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_Manage_Settings'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="manage-setting" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewGeneralSettings(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('configurations'); ?>"><?php echo Label::getLabel('LBL_General_Settings'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewMeetingTool(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('MeetingTools'); ?>"><?php echo Label::getLabel('LBL_Meeting_Tools'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewPaymentMethods(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('PaymentMethods'); ?>"><?php echo Label::getLabel('LBL_Payment_Methods'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewSocialPlatforms(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('SocialPlatform'); ?>"><?php echo Label::getLabel('LBL_SOCIAL_PLATFORMS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewDiscountCoupons(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Coupons'); ?>"><?php echo Label::getLabel('LBL_Discount_Coupons'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCommissionSettings(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Commission'); ?>"><?php echo Label::getLabel('LBL_Commission_Settings'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewCurrencyManagement(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('CurrencyManagement'); ?>"><?php echo Label::getLabel('LBL_Currency_Management'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewThemeManagement(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Themes') ?>"><?php echo Label::getLabel('LBL_Theme_Management'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php
            }
            if (
                $objPrivilege->canViewBlogPostCategories(true) || $objPrivilege->canViewBlogPosts(true) ||
                $objPrivilege->canViewBlogComments(true) || $objPrivilege->canViewBlogContributions(true)
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#manage-blogs" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_Manage_Blogs'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="manage-blogs" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewBlogPostCategories(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('BlogPostCategories'); ?>"><?php echo Label::getLabel('LBL_BLOG_Categories'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewBlogPosts(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('BlogPosts'); ?>"><?php echo Label::getLabel('LBL_Blog_Posts'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewBlogComments(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('BlogComments'); ?>"><?php echo Label::getLabel('LBL_Blog_Comments'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewBlogContributions(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('BlogContributions'); ?>"><?php echo Label::getLabel('LBL_Blog_Contributions'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php
            }
            if (
                $objPrivilege->canViewMetaTags(true) || $objPrivilege->canViewSeoUrl(true) ||
                $objPrivilege->canViewSiteMap(true) || $objPrivilege->canEditSiteMap(true)
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#manage-seo" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_MANAGE_SEO'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="manage-seo" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewMetaTags(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('MetaTags'); ?>"><?php echo Label::getLabel('LBL_META_TAGS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewSeoUrl(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('UrlRewriting'); ?>"><?php echo Label::getLabel('LBL_SEO_URLS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewRobotsSection(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Bots'); ?>"><?php echo Label::getLabel('LBL_ROBOTS.TXT'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canEditSiteMap(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="javascript:generateSitemap();"><?php echo Label::getLabel('LBL_UPDATE_SITEMAP'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewSiteMap(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo CONF_WEBROOT_FRONT_URL ?>sitemap.xml" target="_blank"><?php echo Label::getLabel('LBL_XML_SITEMAP'); ?></a></li>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Sitemap', '', [], CONF_WEBROOT_FRONT_URL) ?>" target="_blank"><?php echo Label::getLabel('LBL_HTML_SITEMAP'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>
            <!-- Report [ -->
            <?php
            if (
                $objPrivilege->canViewLessonLanguages(true) || $objPrivilege->canViewClassLanguages(true) ||
                $objPrivilege->canViewTeacherPerformance(true) || $objPrivilege->canViewLessonStatsReport(true) ||
                $objPrivilege->canViewSalesReport(true) || $objPrivilege->canViewSettlementsReport(true)
            ) {
            ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#view-reports" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_VIEW_REPORTS'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="view-reports" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewLessonLanguages(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('LessonLanguages'); ?>"><?php echo Label::getLabel('LBL_Lessons_Top_Languages'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewClassLanguages(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ClassLanguages'); ?>"><?php echo Label::getLabel('LBL_Classes_Top_Languages'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewTeacherPerformance(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('TeacherPerformance'); ?>"><?php echo Label::getLabel('LBL_Teacher_Performance'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewLessonStatsReport(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('LessonStats'); ?>"><?php echo Label::getLabel('LBL_LESSON_STATS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewSalesReport(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('SalesReport'); ?>"><?php echo Label::getLabel('LBL_SALES_REPORT'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewSettlementsReport(true)) { ?>
                                <li><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Settlements'); ?>"><?php echo Label::getLabel('LBL_SETTLEMENTS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewAdminEarningsReport(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('admin-earnings'); ?>"><?php echo Label::getLabel('LBL_ADMIN_EARNINGS'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewExportHistory(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Exports'); ?>"><?php echo Label::getLabel('LBL_Export_History'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>
            <!--  ] -->
            <!-- Discussion Forum -->
            <?php if ($objPrivilege->canViewDiscussionForum(true)) { ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#discussion-forum" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_Discussion_Forum'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="discussion-forum" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('Forum'); ?>"><?php echo Label::getLabel('LBL_All_Questions'); ?></a></li>
                            <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ForumReportedQuestions'); ?>"><?php echo Label::getLabel('LBL_Reported_Questions'); ?></a></li>
                            <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ForumTags'); ?>"><?php echo Label::getLabel('LBL_Forum_Tags'); ?></a></li>
                            <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ForumTagRequests'); ?>"><?php echo Label::getLabel('LBL_Requested_Tags'); ?></a></li>
                            <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('ForumReportIssueReasons'); ?>"><?php echo Label::getLabel('LBL_Report_Reasons'); ?></a></li>
                        </ul>
                    </div>
                </li>
            <?php } ?>
            <!--  ] -->
            <?php if ($objPrivilege->canViewAppLabels(true) || $objPrivilege->canViewAppPackages(true)) { ?>
                <li class="menu-item dropdownJs">
                    <button class="menu-section dropdown-toggle-custom menuLinkJs collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mobile-applications" aria-expanded="true" aria-controls="collapseOne">
                        <span class="menu-icon">
                            <svg class="svg" width="24" height="24">
                                <use xlink:href="/images/retina/sprite-aside-menu.svg#icon-requests">
                                </use>
                            </svg>
                        </span>
                        <span class="menu-title menuTitleJs"><?php echo Label::getLabel('LBL_Mobile_Applications'); ?></span>
                        <i class="menu_arrow dropdown-toggle-custom-arrow"></i>
                    </button>
                    <div class="sidebar-dropdown-menu collapse" id="mobile-applications" aria-labelledby="" data-bs-parent="#sidebarNavLinks">
                        <ul class="nav nav-level">
                            <?php if ($objPrivilege->canViewAppLabels(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('AppLabels') ?>"><?php echo Label::getLabel('LBL_App_Labels'); ?></a></li>
                            <?php }
                            if ($objPrivilege->canViewAppPackages(true)) { ?>
                                <li class="nav_item navItemJs"><a class="nav_link navLinkJs" href="<?php echo MyUtility::makeUrl('AppPackages') ?>"><?php echo Label::getLabel('LBL_App_Packages'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>
        </ul>
    </div>
</sidebar>