/* global fcom, langLbl */
$(document).ready(function () {
    search(document.frmForumQuestSearch);
});
(function () {
    var active = 1;
    var inActive = 0;
    var dv = '#listing';
    search = function (form) {
        fcom.ajax(fcom.makeUrl('Forum', 'search'), fcom.frmData(form), function (res) {
            $(dv).html(res);
        });
    };

    reloadList = function () {
        search(document.frmForumQuestSearch);
    };

    goToSearchPage = function (pageno) {
        var frm = document.frmQuesSearchPaging;
        $(frm.pageno).val(pageno);
        search(frm);
    };

    clearSearch = function () {
        document.frmForumQuestSearch.reset();
        search(document.frmForumQuestSearch);
    };


    view = function (quesId) {
        fcom.ajax(fcom.makeUrl('Forum', 'view', [quesId]), '', function (t) {
            $.facebox(t, 'faceboxSmall');
        });
    };

    markArchived = function (id) {
        if (!confirm(langLbl.confirmArchive)) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('Forum', 'markArchived'), {id: id}, function (res) {
            reloadList();
        });

    };

    deleteRecord = function (id) {
        if (!confirm(langLbl.confirmDelete)) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('Forum', 'deleteRecord'), {id: id}, function (res) {
            reloadList();
        });
    };

    viewComments = function (qId, page)
    {
        queId = qId;
        var page = page || 1;
        fcom.ajax(fcom.makeUrl('Forum', 'searchComments'), {que_id: queId, page: page}, function (response) {
            $.facebox(response, 'facebox-medium');
        });
    };

    goToCommentsSearchPage = function (page) {
        var frm = document.frmUserSearchPaging;
        $(frm.page).val(page);
        viewComments(queId, page);
    };

})();
