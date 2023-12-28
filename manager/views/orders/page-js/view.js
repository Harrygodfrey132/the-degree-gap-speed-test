/* global fcom */
(function () {
    updatePayment = function (form) {
        if (!$(form).validate()) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl("Orders", "updatePayment"), fcom.frmData(form), function (t) {
            location.reload();
        });
    };
    updateStatus = function (payId, status) {
        if (!confirm(langLbl.confirmProceed)) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl("Orders", "updateStatus"), {payId: payId, status: status}, function (t) {
            location.reload();
        });
    };
    showText = function(event, show) {
        var str = $(event).attr('text');
        if(show) {
            $(event).siblings('.break-me').html(str);
            $(event).addClass('hide');
            $(event).siblings('.show-less').removeClass('hide');
        } else {
            $(event).siblings('.break-me').html(str.substring(0, 150));
            $(event).addClass('hide');
            $(event).siblings('.show-more').removeClass('hide');
        }
    }
})();
