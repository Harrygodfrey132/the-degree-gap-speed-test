/* global fcom, langLbl */
$(document).ready(function () {
    search(document.frmReportedQueSearch);
});
(function () {
    var dv = '#listing';
    search = function (form) {
        fcom.ajax(fcom.makeUrl('ForumReportedQuestions', 'search'), fcom.frmData(form), function (res) {
            $(dv).html(res);
        });
    };

    goToSearchPage = function (pageno) {
        var frm = document.frmReportQueSearchPaging;
        $(frm.pageno).val(pageno);
        search(frm);
    };

    clearSearch = function () {
        document.frmReportedQueSearch.reset();
        search(document.frmReportedQueSearch);
    };

    view = function (reportId) {
        fcom.ajax(fcom.makeUrl('ForumReportedQuestions', 'view', [reportId]), '', function (t) {
            $.facebox(t, 'faceboxSmall');
        });
    };

    actionForm = function (reportId) {
        fcom.ajax(fcom.makeUrl('ForumReportedQuestions', 'actionForm', [reportId]), '', function (response) {
            $.facebox(response, 'faceboxWidth');
        });
    };

    setupAction = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('ForumReportedQuestions', 'setupAction'), fcom.frmData(frm), function (res) {
            $.facebox.close();
            search(document.frmReportQueSearchPaging);
        });
    };


})();
