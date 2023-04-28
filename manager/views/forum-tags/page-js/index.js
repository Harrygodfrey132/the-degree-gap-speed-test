/* global fcom, langLbl */
$(document).ready(function () {
    search(document.frmForumTagSearch);
});
(function () {
    var active = 1;
    var inActive = 0;
    var dv = '#listing';
    search = function (form) {
        fcom.ajax(fcom.makeUrl('ForumTags', 'search'), fcom.frmData(form), function (res) {
            $(dv).html(res);
        });
    };

    goToSearchPage = function (pageno) {
        var frm = document.frmLessonSearchPaging;
        $(frm.pageno).val(pageno);
        search(frm);
    };

    clearSearch = function () {
        document.frmForumTagSearch.reset();
        search(document.frmForumTagSearch);
    };
    form = function (id) {
        fcom.ajax(fcom.makeUrl('ForumTags', 'form', [id]), '', function (response) {
            $.facebox(response);
        });
    };
    setup = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('ForumTags', 'setup'), fcom.frmData(frm), function (res) {
            search(document.frmForumTagSearch);
            let element = $('.tabs_nav a.active').parent().next('li');
            $(document).trigger('close.facebox');
        });
    };

    deleteRecord = function (id) {
        if (!confirm(langLbl.confirmDelete)) {
            return;
        }
        var data = 'ftag_id=' + id;
        fcom.updateWithAjax(fcom.makeUrl('ForumTags', 'deleteRecord'), data, function (res) {
            search(document.frmForumTagSearch);
        });
    };
    restoreTag = function (id) {
        if (!confirm(langLbl.confirmRestore)) {
            return;
        }
        var data = 'ftag_id=' + id;
        fcom.updateWithAjax(fcom.makeUrl('ForumTags', 'restoreTag'), data, function (res) {
            search(document.frmForumTagSearch);
        });
    };
    activeStatus = function (obj) {
        if (!confirm(langLbl.confirmUpdateStatus)) {
            e.preventDefault();
            return;
        }
        var ftagId = parseInt(obj.id);
        var data = 'ftag_id=' + ftagId + "&status=" + active;
        fcom.ajax(fcom.makeUrl('ForumTags', 'changeStatus'), data, function (res) {
            $(obj).removeClass("inactive");
            $(obj).addClass("active");
            $(".status_" + ftagId).attr('onclick', 'inactiveStatus(this)');
        });
    };
    inactiveStatus = function (obj) {
        if (!confirm(langLbl.confirmUpdateStatus)) {
            e.preventDefault();
            return;
        }
        var ftagId = parseInt(obj.id);
        var data = 'ftag_id=' + ftagId + "&status=" + inActive;
        fcom.ajax(fcom.makeUrl('ForumTags', 'changeStatus'), data, function (res) {
            $(obj).removeClass("active");
            $(obj).addClass("inactive");
            $(".status_" + ftagId).attr('onclick', 'activeStatus(this)');
        });
    };
})();
