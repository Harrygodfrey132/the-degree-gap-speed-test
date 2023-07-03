/* global fcom */

$(document).ready(function () {
    searchExports(document.srchForm);
});
(function () {
    goToSearchPage = function (pageno) {
        var frm = document.srchFormPaging;
        $(frm.pageno).val(pageno);
        searchExports(frm);
    }
    searchExports = function (form) {
        var dv = $('#listing');
        fcom.ajax(fcom.makeUrl('Exports', 'search'), fcom.frmData(form), function (res) {
            dv.html(res);
        });
    };
    reloadOrderList = function () {
        searchExports(document.srchFormPaging);
    };
    clearSearch = function () {
        document.srchForm.reset();
        searchExports(document.srchForm);
    };
})();
