/* global langLbl, fcom */

$(function () {
    copyCode = function () {
        try {
            let text = document.getElementById('referral_code').value;
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.className = "copiedCode";
            $("#referral_code").after(textArea);
            textArea.focus();
            textArea.select();
            document.execCommand('copy');
            textArea.style.display = "none";
            $('.copiedCode').remove();
            fcom.success('copied!');
        } catch (err) {
            console.error('Failed to copy: ', err);
        }
    }

    goToSearchPage = function (pageno) {
        var frm = document.frmSearchPaging;
        $(frm.pageno).val(pageno);
        search(frm);
    };
    search = function (frm) {
        fcom.ajax(fcom.makeUrl('Refer', 'search'), fcom.frmData(frm), function (response) {
            $("#listing").html(response);
        });
    };
    clearSearch = function () {
        document.frmRewardPointSearch.reset();
        search(document.frmRewardPointSearch);
    };
    closeForm = function () {
        $(document).trigger('close.facebox');
    };
    sendMails = function (frm) {
        fcom.updateWithAjax(fcom.makeUrl('Refer', 'sendMails'), fcom.frmData(frm), function (response) {
            if (response.status) {
                $(".tagit").tagit('removeAll');
            }

        });
    };
    redeemPoints = function (userID, creditBalance) {
        if (!confirm('Are you sure you want to redeem these points to wallet?')) {
            return false;
        }
        var data = "user_id=" + userID + "&reward_points=" + creditBalance;
        fcom.updateWithAjax(fcom.makeUrl('Refer', 'redeemPoints'), data, function (response) {
            if (response.status) {
               location.reload();
            }

        });
    };
    search();
});

$(document).ready(function () {
    $(".tagit").tagit({
        fieldName: "mails[]",
        beforeTagAdded: function (event, ui) {
            return isEmail(ui.tagLabel);
        }
    });
    function isEmail(email) {
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        return regex.test(email);
    }
});