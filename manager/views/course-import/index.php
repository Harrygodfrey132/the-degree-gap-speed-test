<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="page">
    <div class="fixed_container">
        <div class="row">
            <div class="space">  
                <div class="page__title">
                    <div class="row">
                        <div class="col--first col-lg-6">
                            <span class="page__icon"><i class="ion-android-star"></i></span>
                            <h5><?php echo Label::getLabel('LBL_Course_Import'); ?></h5>
                            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
                        </div>
                    </div>
                    <div class="row" id="courseImportFormBlock">
                        <?php echo Label::getLabel('LBL_Loading..'); ?>
                    </div>
                </div>	              
            </div>     
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        importForms();
    });

    (function () {
        var dv = '#courseImportFormBlock';
        importForms = function () {
            fcom.ajax(fcom.makeUrl('CourseImport', 'courseImportForm'), '', function (t) {
                $(dv).html(t);
            });
        };

        submitImportUploadedCourse = function () {
            var data = new FormData();
            $inputs = $('#courseImportForm input[type=text],#courseImportForm select,#courseImportForm input[type=hidden]');
            $inputs.each(function () {
                data.append(this.name, $(this).val());
            });
            $.each($('#import_file')[0].files, function (i, file) {
                data.append('import_file', file);
                fcom.ajaxMultipart(fcom.makeUrl('CourseImport', 'submitImportUploadedCourse'), data, function (res) {
                    setTimeout(function(){
                        location.reload();
                    }, 2000);
                }, { fOutMode: 'json', timeout: 0 });
            });
        };

        submitImportUploadedReviews = function () {
            var data = new FormData();
            $inputs = $('#reviewImportForm input[type=text],#reviewImportForm select,#reviewImportForm input[type=hidden]');
            $inputs.each(function () {
                data.append(this.name, $(this).val());
            });
            $.each($('#import_review_file')[0].files, function (i, file) {
                data.append('import_review_file', file);
                fcom.ajaxMultipart(fcom.makeUrl('CourseImport', 'submitImportUploadedReviews'), data, function (res) {
                    setTimeout(function(){
                        location.reload();
                    }, 2000);
                }, { fOutMode: 'json', timeout: 0 });
            });
        };

    })();
</script>