function ajaxRequestDt(e, offCanvasRecord, dataTable) {
    var submitBtn = $(e.currentTarget).find('button[type="submit"]');
    var originalText = submitBtn.html();
    $.ajax({
        type: "POST",
        url: $(e.currentTarget).attr("action"),
        data: new FormData(e.currentTarget),
        processData: false,
        contentType: false,
        beforeSend: function () {
            submitBtn.attr("disabled", true);
            submitBtn.html('<span class="spinner-border spinner-border-sm me-1" role="status"></span> Process...');
        },
        complete: function () {
            submitBtn.attr("disabled", false);
            submitBtn.html(originalText || "Submit");
        },
        success: function (response) {
            if (response.status === false) {
                showToastr('error', 'Gagal', response.message || 'Terjadi kesalahan.');
                return;
            }
            showToastr(response.type || 'success', response.type || 'success', response.message);
            if (offCanvasRecord) {
                offCanvasRecord.hide();
            }
            if (typeof dataTable !== "undefined" && dataTable !== null) {
                dataTable.ajax.reload(null, false);
            }
        },
        error: function (xhr) {
            var msg = xhr.responseJSON && xhr.responseJSON.message 
                ? xhr.responseJSON.message 
                : 'Terjadi kesalahan pada server saat memproses permintaan.';
            showToastr('error', 'Error', msg);
        }
    });
}

function ajaxRequestWithRefresh(e, offCanvasRecord) {
    var submitBtn = $(e.currentTarget).find('button[type="submit"]');
    $.ajax({
        type: "POST",
        url: $(e.currentTarget).attr("action"),
        data: new FormData(e.currentTarget),
        processData: false,
        contentType: false,
        beforeSend: function () {
            submitBtn.attr("disabled", true);
            submitBtn.html("Process...");
        },
        complete: function () {
            submitBtn.attr("disabled", false);
            submitBtn.html("Submit");
        },
        success: function (response) {
            showToastr(response.type, response.type, response.message);
            offCanvasRecord.hide();
            location.reload();
        },
    });
}

function ajaxRequest(e) {
    var submitBtn = $(e.currentTarget).find('button[type="submit"]');
    $.ajax({
        type: "POST",
        url: $(e.currentTarget).attr("action"),
        data: new FormData(e.currentTarget),
        processData: false,
        contentType: false,
        beforeSend: function () {
            submitBtn.attr("disabled", true);
            submitBtn.html("Process...");
        },
        complete: function () {
            submitBtn.attr("disabled", false);
            submitBtn.html("Submit");
        },
        success: function (response) {
            showToastr(response.type, response.type, response.message);
        },
    });
}

function disableSubmit(form, text = "Processing...") {
    const btn = form.querySelector("button[type=submit]");
    if (btn) {
        btn.disabled = true;
        btn.innerText = text;
    }
}
