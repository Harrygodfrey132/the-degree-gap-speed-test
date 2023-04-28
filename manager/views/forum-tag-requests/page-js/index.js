/* global fcom, langLbl */
$(document).ready(function () {
    search(document.srchFrmftagreq);
});
(function () {
    var dv = '#listing';
    goToSearchPage = function (page)
    {
        var frm = document.frmftagreqPaging;
        $(frm.pageno).val(page);
        search(frm);
    }
    search = function (form)
    {
        fcom.ajax(fcom.makeUrl('ForumTagRequests', 'search'), fcom.frmData(form), function (res) {
            $(dv).html(res);
        });
    };
    clearSearch = function ()
    {
        document.srchFrmftagreq.reset();
        search(document.srchFrmftagreq);
    };

    getStatusChangeForm = function (id)
    {
        var id = id || 0;
        if (1 > id) {
            $.appalert(langLbl.invalidRequest, 'error');
            return;
        }

        fcom.ajax(fcom.makeUrl('ForumTagRequests', 'statusChangeForm', [id]), {}, function (response) {
            $.facebox(response, 'facebox-small');
        });
    }

    changeStatus = function (form)
    {
        if (!confirm(langLbl.confirmUpdateStatus)) {
            return;
        }

        if (!$(form).validate()) {
            return;
        }

        fcom.updateWithAjax(fcom.makeUrl('ForumTagRequests', 'changeStatus'), fcom.frmData(form), function (response) {
            console.log(response);
            if ('1' == response.status) {
                search(document.frmftagreqPaging);
            }
            $.facebox.close();
        });
    }
})();