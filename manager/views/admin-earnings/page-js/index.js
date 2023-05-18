/* global langLbl, fcom */
$(function () {
    goToSearchPage = function (pageno) {
        var frm = document.frmSearchPaging;
        $(frm.pageno).val(pageno);
        search(frm);
    };
    search = function (frm) {
        fcom.ajax(fcom.makeUrl('AdminEarnings', 'search'), fcom.frmData(frm), function (response) {
            $("#listing").html(response);
        });
    };
    clearSearch = function () {
        document.frmAdminEarningsSearch.reset();
        search(document.frmAdminEarningsSearch);
    };
    closeForm = function () {
        $(document).trigger('close.facebox');
    }
    view = function (ordId, recordType) {
        fcom.ajax(fcom.makeUrl('AdminEarnings', 'view'), {ordId: ordId, recordType: recordType}, function (res) {
            $.facebox(res, 'facebox-medium');
        });
    };
    search();
});