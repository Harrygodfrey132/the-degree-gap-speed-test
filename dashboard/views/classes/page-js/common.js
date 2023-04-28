/* global fcom, langLbl, search */
(function () {
    cancelForm = function (classId) {
        fcom.ajax(fcom.makeUrl('Classes', 'cancelForm'), {classId: classId}, function (response) {
            $.facebox(response, 'facebox-small');
        });
    };
    cancelSetup = function (form) {
        if (!$(form).validate()) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('Classes', 'cancelSetup'), fcom.frmData(form), function (res) {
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
    feedbackForm = function (classId) {
        fcom.ajax(fcom.makeUrl('Classes', 'feedbackForm'), {classId: classId}, function (response) {
            $.facebox(response, 'facebox-medium');
        });
    };
    feedbackSetup = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        fcom.ajax(fcom.makeUrl('Classes', 'feedbackSetup'), fcom.frmData(frm), function (response) {
            reloadPage(3000);
        });
    };
})();