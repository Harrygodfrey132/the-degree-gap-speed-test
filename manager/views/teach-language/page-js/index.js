/* global fcom, langLbl */
$(document).ready(function () {
    search(document.srchForm);
});
(function () {
    var active = 1;
    var inActive = 0;
    var dv = '#listing';
    search = function (form) {
        fcom.ajax(fcom.makeUrl('TeachLanguage', 'search'), fcom.frmData(form), function (res) {
            $(dv).html(res);
        });
    };
    clearSearch = function () {
        document.srchForm.reset();
        search(document.srchForm);
    };
    form = function (id) {
        fcom.ajax(fcom.makeUrl('TeachLanguage', 'form', [id]), '', function (response) {
            $.yocoachmodal(response);
        });
    };
    langForm = function (tLangId, langId) {
        fcom.ajax(fcom.makeUrl('TeachLanguage', 'langForm', [tLangId, langId]), '', function (response) {
            $.yocoachmodal(response);
        });
    };
    setup = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('TeachLanguage', 'setup'), fcom.frmData(frm), function (res) {
            search(document.srchForm);
            let element = $('.tab-inline a.active').parent().next('li');
            if (element.length > 0) {
                let langId = element.find('a').attr('data-id');
                langForm(res.tLangId, langId);
                return;
            }
            $.yocoachmodal.close();
        });
    };
    langSetup = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('TeachLanguage', 'langSetup'), fcom.frmData(frm), function (res) {
            search(document.srchForm);
            let element = $('.tab-inline a.active').parent().next('li');
            if (element.length > 0) {
                if (!element.find('a').hasClass('media-js')) {
                    let langId = element.find('a').attr('data-id');
                    langForm(res.tLangId, langId);
                } else {
                    mediaForm(res.tLangId);
                }
                return;
            }
            $.yocoachmodal.close();
        });
    };
    deleteRecord = function (id) {
        if (!confirm(langLbl.confirmDelete)) {
            return;
        }
        var data = 'tLangId=' + id;
        fcom.updateWithAjax(fcom.makeUrl('TeachLanguage', 'deleteRecord'), data, function (res) {
            search(document.srchForm);
        });
    };
    activeStatus = function (obj) {
        if (!confirm(langLbl.confirmUpdateStatus)) {
            e.preventDefault();
            return;
        }
        var tLangId = parseInt(obj.id);
        var data = 'tLangId=' + tLangId + "&status=" + active;
        fcom.ajax(fcom.makeUrl('TeachLanguage', 'changeStatus'), data, function (res) {
            $(obj).removeClass("inactive");
            $(obj).addClass("active");
            $(".status_" + tLangId).attr('onclick', 'inactiveStatus(this)');
            search(document.srchForm);
        });
    };
    inactiveStatus = function (obj) {
        if (!confirm(langLbl.confirmUpdateStatus)) {
            e.preventDefault();
            return;
        }
        var tLangId = parseInt(obj.id);
        var data = 'tLangId=' + tLangId + "&status=" + inActive;
        fcom.ajax(fcom.makeUrl('TeachLanguage', 'changeStatus'), data, function (res) {
            $(obj).removeClass("active");
            $(obj).addClass("inactive");
            $(".status_" + tLangId).attr('onclick', 'activeStatus(this)');
            search(document.srchForm);
        });
    };

    mediaForm = function (tLangId) {
        fcom.ajax(fcom.makeUrl('TeachLanguage', 'mediaForm', [tLangId]), '', function (response) {
            $.yocoachmodal(response);
        });
    };
    removeFile = function (tLangId, fileType) {
        if (!confirm(langLbl.confirmDeleteImage)) {
            return;
        }
        fcom.updateWithAjax(fcom.makeUrl('TeachLanguage', 'removeFile', [tLangId, fileType]), '', function (t) {
            mediaForm(tLangId);
        });
    };
    uploadImage = function (input, tlanguageId, type) {
        if (input.files[0]) {
            uploadFile(input.files[0], tlanguageId, type);
        }
    };
    uploadFile = function (file, tlanguageId, type) {
        let formData = new FormData();
        formData.append('file', file);
        formData.append('imageType', type);
        fcom.ajaxMultipart(fcom.makeUrl('TeachLanguage', 'uploadFile', [tlanguageId]), formData, function (res) {
            search(document.frmSpokenLanguageSearch);
            mediaForm(tlanguageId);
        }, {fOutMode: 'json'});
    }
})();
$(document).on('click', '.tlanguageFile-Js', function () {
    $('.tlang_image_file').trigger('click');
});
$(document).on('click', '.tlanguageFlagFile-Js', function () {
    $('.tlang_flag_file').trigger('click');
});
