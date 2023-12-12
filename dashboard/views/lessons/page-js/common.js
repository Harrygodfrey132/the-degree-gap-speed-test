/* global fcom, langLbl */
(function () {
    scheduleForm = function (lessonId) {
        fcom.ajax(fcom.makeUrl('Lessons', 'scheduleForm'), {lessonId: lessonId}, function (response) {
            $.facebox(response, 'facebox-large');
        });
    };
    scheduleSetup = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        fcom.ajax(fcom.makeUrl('Lessons', 'scheduleSetup'), fcom.frmData(frm), function (response) {
            var res = JSON.parse(response);
            if (res.status == 1) {
                if (typeof search !== 'undefined') {
                    search(document.frmSearchPaging);
                } else {
                    reloadPage(0);
                }
                $.facebox.close();
            }
        });
    };
    rescheduleForm = function (lessonId) {
        fcom.ajax(fcom.makeUrl('Lessons', 'rescheduleForm'), {lessonId: lessonId}, function (response) {
            $.facebox(response, 'facebox-large booking-calendar-pop-js');
        });
    };
    rescheduleSetup = function (frm) {
        var rescheduleReason = $('#reschedule-reason-js').val();
        if ($.trim(rescheduleReason) == "") {
            $('.booking-calendar-pop-js').animate({scrollTop: 0}, 500);
            return false;
        }
        if (!$(frm).validate()) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('Lessons', 'rescheduleSetup'), fcom.frmData(frm), function (res) {
            if (res.status == 1) {
                if (typeof search !== 'undefined') {
                    search(document.frmSearchPaging);
                } else {
                    reloadPage(1000);
                }
                $.facebox.close();
            }
        });
    };
    cancelForm = function (lessonId) {
        fcom.ajax(fcom.makeUrl('Lessons', 'cancelForm'), {lessonId: lessonId}, function (response) {
            $.facebox(response, 'facebox-medium');
        });
    };
    cancelSetup = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('Lessons', 'cancelSetup'), fcom.frmData(frm), function (res) {
            if (res.status == 1) {
                if (typeof search !== 'undefined') {
                    search(document.frmSearchPaging);
                } else {
                    reloadPage(1000);
                }
                $.facebox.close();
            }
        });
    };
    feedbackForm = function (lessonId) {
        fcom.ajax(fcom.makeUrl('Lessons', 'feedbackForm'), {lessonId: lessonId}, function (response) {
            $.facebox(response, 'facebox-medium');
        });
    };
    feedbackSetup = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        fcom.ajax(fcom.makeUrl('Lessons', 'feedbackSetup'), fcom.frmData(frm), function (response) {
            reloadPage(300);
        });
    };
    planListing = function (attachedPlanId) {
        fcom.ajax(fcom.makeUrl('Plans', 'search'), {attachedPlanId: attachedPlanId, listing_type: 1}, function (response) {
            $.facebox(response, 'facebox-large');
        });
    };

    endLesson = function (lessonId) {
        if (confirm(endLessonConfirmMsg)) {
            if (typeof statusInterval !== 'undefined') {
                clearInterval(statusInterval);
            }
            var action = fcom.makeUrl('Lessons', 'endMeeting');
            fcom.ajax(action, { lessonId: lessonId }, function (response) {
                if (typeof search !== 'undefined') {
                    search(document.frmSearchPaging);
                } else {
                    reloadPage(1000);
                }
            });
        }
    };
})();