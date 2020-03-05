jQuery(document).ready(function () {

    if (typeof $.fn.dataTable.defaults !== "undefined") {
        $.extend($.fn.dataTable.defaults, {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
            },
            lengthMenu: [
                [10, 20, 50, 100, 200, 500, -1],
                [10, 20, 50, 100, 200, 500, "ALL"]
            ],
            drawCallback: function (settings) {
                $('[data-toggle="m-tooltip"]').tooltip();
            }
        });
    }
});
jQuery(document).on("keypress", ".m-input__decimal", function (evt) {
    return (/^[0-9]*\.?[0-9]*$/).test($(this).val() + evt.key);
});