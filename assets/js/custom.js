var tempWindow;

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
    App.setAssetsPath("./assets/");

    toastr.options = {
        "positionClass": "toast-bottom-right",
    };
});
jQuery(document).on("keypress", ".m-input__decimal", function (evt) {
    return (/^[0-9]*\.?[0-9]*$/).test($(this).val() + evt.key);
});

(function ($) {
    $.fn.donetyping = function (callback) {
        var _this = $(this);
        var x_timer;
        _this.keyup(function () {
            clearTimeout(x_timer);
            x_timer = setTimeout(clear_timer, 500);
        });

        function clear_timer() {
            clearTimeout(x_timer);
            callback.call(_this);
        }
    }
})(jQuery);

/*** Number Format ***/
var numberFormat = function (numbers) {
    if (numbers) {
        var _num = numbers.toString().replace(/,/g, "");
        _num = parseFloat(_num).toFixed(2);

        var components = _num.toString().split(".");
        components[0] = components[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        return components.join(".");
    } else {
        return "0.00";
    }
}

var toNumber = function (numbers) {
    if (numbers) {
        var _num = numbers.toString().replace(/,/g, "");
        _num = parseFloat(_num).toFixed(2);
        return _num;
    } else {
        return "0.00";
    }
}
/*** Number Format ***/