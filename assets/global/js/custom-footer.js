var setNavFocus = function () {
	var _bodyIdentifier = $("body").data("identifier");
	var _sideBarMenu = $("ul.page-sidebar-menu");
	var _sideList = _sideBarMenu.find("li.nav-item");

	if (typeof _bodyIdentifier !== "undefined" && _bodyIdentifier !== "empty") {
		_sideList.removeClass("active");

		_sideList.each(function (i, v) {
			if ($(v).hasClass(_bodyIdentifier) == true) {
				$(v).addClass("active");

				var _submenu = $(v).parent("ul.sub-menu");
				if (typeof _submenu !== "undefined") {
					_parentList = _submenu.parent("li.nav-item");
					_parentList.addClass("active open");
					_parentList.find("span.arrow").removeClass("open");
					_parentList.find("span.arrow").addClass("open");
				}
			}
		});
	}

	_sideBarMenu.on("click", "> li.nav-item", function () {
		var _self = $(this);
		_parentMenu = _self.parent("ul.page-sidebar-menu");
		_parentSubMenu = _self.find("ul.sub-menu");

		if (typeof _parentMenu !== "undefined" && typeof _parentSubMenu !== "undefined") {
			var _arrow = _self.find("span.arrow");
			if (typeof _arrow !== "undefined" && _self.hasClass("open")) {
				_arrow.removeClass("open");
				_arrow.addClass("open");
			} else {
				_arrow.removeClass("open");
			}
		}
	});
}
var startPbLoader = function () {
	var loaderModal = $("#modal_form_loading");
	if (typeof loaderModal !== "undefined") { loaderModal.modal("show"); return "start progress bar loader..."; }
}

var endPbLoader = function () {
	var loaderModal = $("#modal_form_loading");
	if (typeof loaderModal !== "undefined") { loaderModal.modal("hide"); return "end progress bar loader..."; }
}

var doneTypingSearchDt = function (cObject, dtTable) {
	var stoppedTyping;
	var $filterBox = cObject.parents('.dataTables_wrapper').find('.dataTables_filter input');

	$filterBox.off('keyup');
	$filterBox.unbind();

	$filterBox.on('keyup', function () {
		if (stoppedTyping) clearTimeout(stoppedTyping);
		stoppedTyping = setTimeout($.proxy(function (e) {
			dtTable.search(this.value).draw();
		}, this), 500);
		return false;
	});
}

var doneTypingFields = function (cObject) {
	var stoppedTyping;
	var $filterBox = cObject;

	$filterBox.off('keyup');
	$filterBox.unbind();

	$filterBox.on('keyup', function () {
		var tempData = {};
		var _self = $(this);
		if (stoppedTyping) clearTimeout(stoppedTyping);
		stoppedTyping = setTimeout($.proxy(function (e) {
			var _name = _self.attr("name");
			var _value = _self.val();
			var _tempData = Object.assign({}, { [_name]: _value });
			tempData = Object.assign({}, _tempData);
		}, this), 500);
		return tempData;
	});
}

var sidebarClose = function (isClose = false) {
	var htmlBody = $("html body");
	if (isClose == true) {
		if (typeof htmlBody !== "undefined" && !htmlBody.hasClass("page-sidebar-closed")) {
			htmlBody.addClass("page-sidebar-closed");
		}
	} else {
		if (typeof htmlBody !== "undefined" && htmlBody.hasClass("page-sidebar-closed")) {
			htmlBody.removeClass("page-sidebar-closed");
		}
	}
}

jQuery(document).on("click", ".menu-toggler.sidebar-toggler", function () {
	var _self = $(this);
	var _body = _self.closest("body");
	if (typeof _body !== "undefined" && _body.length > 0) {
		if (_body.hasClass("page-sidebar-closed")) {
			sessionStorage.setItem("menu-toggle", true);
		} else {
			sessionStorage.setItem("menu-toggle", false);
		}
	}
});

var isToggleMenu = function () {
	var menuToggled = sessionStorage.getItem("menu-toggle");
	menuToggled = (typeof menuToggled !== "undefined" && menuToggled !== null) ? menuToggled : "true";
	console.log(menuToggled);
	var bool = (typeof menuToggled !== "undefined" && menuToggled == "true") ? true : false;
	sidebarClose(bool);
	return bool;
}

jQuery(document).ready(function () {
	setNavFocus();
	isToggleMenu();
});