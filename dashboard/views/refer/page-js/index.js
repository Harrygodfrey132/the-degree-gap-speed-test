/* global langLbl, fcom */

$(function () {
    copyCode = () => {
        try {
            let text = document.getElementById('referral_code').value;
            const textArea = document.createElement("textarea");
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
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
    search();
});

$(document).ready(function () {
    $(".tagit").tagit({
        fieldName: "mails[]",
        beforeTagAdded: function (event, ui) {
            console.log(ui.tagLabel);
            console.log(event);
            console.log(isEmail(ui.tagLabel));
            return isEmail(ui.tagLabel);
        }
    });
    function isEmail(email) {
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        return regex.test(email);
    }
});