/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./src/blocks/post-block/edit.js":
/*!***************************************!*\
  !*** ./src/blocks/post-block/edit.js ***!
  \***************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (/* binding */ Edit)
/* harmony export */ });
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/block-editor */ "@wordpress/block-editor");
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/element */ "@wordpress/element");
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_element__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_api_fetch__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/api-fetch */ "@wordpress/api-fetch");
/* harmony import */ var _wordpress_api_fetch__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_api_fetch__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _inspector__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./inspector */ "./src/blocks/post-block/inspector.js");
function _slicedToArray(r, e) { return _arrayWithHoles(r) || _iterableToArrayLimit(r, e) || _unsupportedIterableToArray(r, e) || _nonIterableRest(); }
function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
function _iterableToArrayLimit(r, l) { var t = null == r ? null : "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (null != t) { var e, n, i, u, a = [], f = !0, o = !1; try { if (i = (t = t.call(r)).next, 0 === l) { if (Object(t) !== t) return; f = !1; } else for (; !(f = (e = i.call(t)).done) && (a.push(e.value), a.length !== l); f = !0); } catch (r) { o = !0, n = r; } finally { try { if (!f && null != t["return"] && (u = t["return"](), Object(u) !== u)) return; } finally { if (o) throw n; } } return a; } }
function _arrayWithHoles(r) { if (Array.isArray(r)) return r; }
var Spinner = wp.components.Spinner;




function Edit(_ref) {
  var attributes = _ref.attributes,
    setAttributes = _ref.setAttributes;
  var layout = attributes.layout,
    postType = attributes.postType,
    postsPerPage = attributes.postsPerPage,
    orderBy = attributes.orderBy,
    order = attributes.order,
    postId = attributes.postId,
    quickQuery = attributes.quickQuery,
    imageSize = attributes.imageSize,
    showThumbnail = attributes.showThumbnail,
    showContent = attributes.showContent,
    showCategory = attributes.showCategory,
    showMetaCat = attributes.showMetaCat,
    contentLimit = attributes.contentLimit,
    showMetaDate = attributes.showMetaDate,
    showMetaUser = attributes.showMetaUser,
    showMetaIcon = attributes.showMetaIcon;
  var blockProps = (0,_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_0__.useBlockProps)();
  var _useState = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_1__.useState)([]),
    _useState2 = _slicedToArray(_useState, 2),
    htmlContent = _useState2[0],
    setHtmlContent = _useState2[1];
  var _useState3 = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_1__.useState)([]),
    _useState4 = _slicedToArray(_useState3, 2),
    isRender = _useState4[0],
    setIsRender = _useState4[1];
  var _useState5 = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_1__.useState)([]),
    _useState6 = _slicedToArray(_useState5, 2),
    allImgSizes = _useState6[0],
    setAllImgSizes = _useState6[1];
  var _useState7 = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_1__.useState)(true),
    _useState8 = _slicedToArray(_useState7, 2),
    loading = _useState8[0],
    setLoading = _useState8[1];
  var _useState9 = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_1__.useState)(),
    _useState10 = _slicedToArray(_useState9, 2),
    signalController = _useState10[0],
    setSignalController = _useState10[1];
  var controller = typeof AbortController === 'undefined' ? undefined : new AbortController();
  var setAttributesRender = function setAttributesRender(value) {
    setAttributes(value);
    setIsRender(!isRender);
  };
  var fetch_all_image_size = function fetch_all_image_size() {
    _wordpress_api_fetch__WEBPACK_IMPORTED_MODULE_2___default()({
      path: '/rawadd/v2/image-size',
      signal: controller === null || controller === void 0 ? void 0 : controller.signal
    }).then(function (imageSizes) {
      setAllImgSizes(imageSizes);
    });
  };
  (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_1__.useEffect)(function () {
    fetch_all_image_size();
  }, []);

  // Fetch posts when query attributes change
  (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_1__.useEffect)(function () {
    signalController === null || signalController === void 0 || signalController.abort();
    setSignalController(controller);
    setLoading(true);
    _wordpress_api_fetch__WEBPACK_IMPORTED_MODULE_2___default()({
      path: 'rawadd/v2/posts',
      method: 'POST',
      data: {
        postType: postType || 'post',
        postsPerPage: postsPerPage || 5,
        layout: layout,
        orderBy: orderBy,
        order: order,
        postId: postId,
        quickQuery: quickQuery,
        imageSize: imageSize,
        showThumbnail: showThumbnail,
        showContent: showContent,
        showCategory: showCategory,
        showMetaCat: showMetaCat,
        contentLimit: contentLimit,
        showMetaDate: showMetaDate,
        showMetaUser: showMetaUser,
        showMetaIcon: showMetaIcon
      }
    }).then(function (data) {
      setHtmlContent(data.html);
      setLoading(false);
    })["catch"](function (err) {
      console.error('API Fetch Error:', err);
      setLoading(false);
    });
  }, [isRender]);
  return /*#__PURE__*/React.createElement("div", blockProps, /*#__PURE__*/React.createElement(_inspector__WEBPACK_IMPORTED_MODULE_3__["default"], {
    attributes: attributes,
    setAttributes: setAttributes,
    setAttributesRender: setAttributesRender,
    allImgSizes: allImgSizes
  }), loading || !htmlContent ? /*#__PURE__*/React.createElement(Spinner, {
    className: 'rawadd-spinner'
  }) : /*#__PURE__*/React.createElement("div", {
    dangerouslySetInnerHTML: {
      __html: htmlContent
    }
  }));
}

/***/ }),

/***/ "./src/blocks/post-block/index.js":
/*!****************************************!*\
  !*** ./src/blocks/post-block/index.js ***!
  \****************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_blocks__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/blocks */ "@wordpress/blocks");
/* harmony import */ var _wordpress_blocks__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_blocks__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/i18n */ "@wordpress/i18n");
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _edit__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./edit */ "./src/blocks/post-block/edit.js");



(0,_wordpress_blocks__WEBPACK_IMPORTED_MODULE_0__.registerBlockType)("rawadd/post-block", {
  title: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)("RawAdd: Blog Post", "rawadd-core-pro"),
  category: "widgets",
  apiVersion: 2,
  description: "The post grid block, RawAdd: Blog Post",
  icon: "admin-post",
  supports: {
    align: ['center', 'wide', 'full']
  },
  keywords: [(0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)("post grid"), (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)("the post grid")],
  save: function save() {
    return null;
  },
  edit: _edit__WEBPACK_IMPORTED_MODULE_2__["default"]
});

/***/ }),

/***/ "./src/blocks/post-block/inspector.js":
/*!********************************************!*\
  !*** ./src/blocks/post-block/inspector.js ***!
  \********************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (/* binding */ Inspector)
/* harmony export */ });
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/i18n */ "@wordpress/i18n");
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/block-editor */ "@wordpress/block-editor");
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/components */ "@wordpress/components");
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__);



function Inspector(_ref) {
  var attributes = _ref.attributes,
    setAttributes = _ref.setAttributes,
    setAttributesRender = _ref.setAttributesRender,
    allImgSizes = _ref.allImgSizes;
  var layout = attributes.layout,
    postType = attributes.postType,
    postsPerPage = attributes.postsPerPage,
    orderBy = attributes.orderBy,
    order = attributes.order,
    postId = attributes.postId,
    quickQuery = attributes.quickQuery,
    imageSize = attributes.imageSize,
    showThumbnail = attributes.showThumbnail,
    showContent = attributes.showContent,
    showCategory = attributes.showCategory,
    showMetaCat = attributes.showMetaCat,
    contentLimit = attributes.contentLimit,
    showMetaDate = attributes.showMetaDate,
    showMetaUser = attributes.showMetaUser,
    showMetaIcon = attributes.showMetaIcon;
  return /*#__PURE__*/React.createElement(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__.InspectorControls, null, /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.PanelBody, {
    title: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Query Settings', 'rawadd-core')
  }, /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.SelectControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Style', 'rawadd-core'),
    value: layout,
    options: [{
      label: 'Default',
      value: 'default'
    }, {
      label: 'Circle Image',
      value: 'circle-image'
    }],
    onChange: function onChange(val) {
      return setAttributesRender({
        layout: val
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.SelectControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Post Type', 'rawadd-core'),
    value: postType,
    options: [{
      label: 'Post',
      value: 'post'
    }, {
      label: 'Page',
      value: 'page'
    }],
    onChange: function onChange(val) {
      return setAttributesRender({
        postType: val
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Posts Per Page', 'rawadd-core'),
    type: "number",
    value: postsPerPage,
    onChange: function onChange(val) {
      return setAttributesRender({
        postsPerPage: parseInt(val) || 4
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.SelectControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Quick Query', 'rawadd-core'),
    value: quickQuery,
    options: [{
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("--Quick Query--"),
      value: 'default'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Popular Post (1 Day View)"),
      value: 'popular_post_1_day_view'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Popular Post (7 Days View)"),
      value: 'popular_post_7_days_view'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Popular Post (30 Days View)"),
      value: 'popular_post_30_days_view'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Popular Post (All time View)"),
      value: 'popular_post_all_times_view'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Most Comment (1 Day)"),
      value: 'most_comment_1_day'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Most Comment (7 Days)"),
      value: 'most_comment_7_days'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Most Comment (30 Days)"),
      value: 'most_comment_30_days'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Random Posts (7 Days)"),
      value: 'random_post_7_days'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Random Post (30 Days)"),
      value: 'random_post_30_days'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Related Posts (Category)"),
      value: 'related_category'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Related Posts (Tag)"),
      value: 'related_tag'
    }, {
      label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Related Posts (Tag and Category)"),
      value: 'related_cat_tag'
    }],
    onChange: function onChange(quickQuery) {
      return setAttributesRender({
        quickQuery: quickQuery
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.SelectControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Order By', 'rawadd-core'),
    value: orderBy,
    options: [{
      label: 'Date',
      value: 'date'
    }, {
      label: 'Title',
      value: 'title'
    }, {
      label: 'Author',
      value: 'author'
    }, {
      label: 'Random',
      value: 'rand'
    }],
    onChange: function onChange(val) {
      return setAttributesRender({
        orderBy: val
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.SelectControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Order', 'rawadd-core'),
    value: order,
    options: [{
      label: 'DESC',
      value: 'DESC'
    }, {
      label: 'ASC',
      value: 'ASC'
    }],
    onChange: function onChange(val) {
      return setAttributesRender({
        order: val
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Post IDs (comma separated)', 'rawadd-core'),
    value: postId,
    onChange: function onChange(val) {
      return setAttributesRender({
        postId: val
      });
    }
  }), /*#__PURE__*/React.createElement("hr", null), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.SelectControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Image Size", "rawadd-core"),
    options: allImgSizes,
    value: imageSize,
    onChange: function onChange(imageSize) {
      setAttributesRender({
        imageSize: imageSize
      });
    }
  }), /*#__PURE__*/React.createElement("h5", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Visibility Section', 'rawadd-core')), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.ToggleControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Show Thumbnail", "rawadd-core"),
    checked: showThumbnail,
    onChange: function onChange(val) {
      return setAttributesRender({
        showThumbnail: val ? 'on' : ''
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.ToggleControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Show Excerpt", "rawadd-core"),
    checked: showContent,
    onChange: function onChange(val) {
      return setAttributesRender({
        showContent: val ? 'on' : ''
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.ToggleControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Show Above Category", "rawadd-core"),
    checked: showCategory,
    onChange: function onChange(val) {
      return setAttributesRender({
        showCategory: val ? 'on' : ''
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.ToggleControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Show Meta Category", "rawadd-core"),
    checked: showMetaCat,
    onChange: function onChange(val) {
      return setAttributesRender({
        showMetaCat: val ? 'on' : ''
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.ToggleControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Show Meta Date", "rawadd-core"),
    checked: showMetaDate,
    onChange: function onChange(val) {
      return setAttributesRender({
        showMetaDate: val ? 'on' : ''
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.ToggleControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Show Meta User", "rawadd-core"),
    checked: showMetaUser,
    onChange: function onChange(val) {
      return setAttributesRender({
        showMetaUser: val ? 'on' : ''
      });
    }
  }), /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.ToggleControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)("Allow Meta Icon", "rawadd-core"),
    checked: showMetaIcon,
    onChange: function onChange(val) {
      return setAttributesRender({
        showMetaIcon: val ? 'on' : ''
      });
    }
  }), /*#__PURE__*/React.createElement("h5", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Others Settings', 'rawadd-core')), showContent && /*#__PURE__*/React.createElement(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
    label: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__.__)('Content Limit', 'rawadd-core'),
    type: "number",
    value: contentLimit,
    onChange: function onChange(val) {
      return setAttributesRender({
        contentLimit: parseInt(val) || ''
      });
    }
  })));
}

/***/ }),

/***/ "@wordpress/api-fetch":
/*!**********************************!*\
  !*** external ["wp","apiFetch"] ***!
  \**********************************/
/***/ ((module) => {

module.exports = window["wp"]["apiFetch"];

/***/ }),

/***/ "@wordpress/block-editor":
/*!*************************************!*\
  !*** external ["wp","blockEditor"] ***!
  \*************************************/
/***/ ((module) => {

module.exports = window["wp"]["blockEditor"];

/***/ }),

/***/ "@wordpress/blocks":
/*!********************************!*\
  !*** external ["wp","blocks"] ***!
  \********************************/
/***/ ((module) => {

module.exports = window["wp"]["blocks"];

/***/ }),

/***/ "@wordpress/components":
/*!************************************!*\
  !*** external ["wp","components"] ***!
  \************************************/
/***/ ((module) => {

module.exports = window["wp"]["components"];

/***/ }),

/***/ "@wordpress/element":
/*!*********************************!*\
  !*** external ["wp","element"] ***!
  \*********************************/
/***/ ((module) => {

module.exports = window["wp"]["element"];

/***/ }),

/***/ "@wordpress/i18n":
/*!******************************!*\
  !*** external ["wp","i18n"] ***!
  \******************************/
/***/ ((module) => {

module.exports = window["wp"]["i18n"];

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	(() => {
/******/ 		// getDefaultExport function for compatibility with non-harmony modules
/******/ 		__webpack_require__.n = (module) => {
/******/ 			var getter = module && module.__esModule ?
/******/ 				() => (module['default']) :
/******/ 				() => (module);
/******/ 			__webpack_require__.d(getter, { a: getter });
/******/ 			return getter;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
/*!*****************************!*\
  !*** ./src/blocks/index.js ***!
  \*****************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _post_block__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./post-block */ "./src/blocks/post-block/index.js");
//Impost post grid block



/*
//UPDATE BLOCK CATEGORY ICON
updateCategory("rawadd", {
    icon: (
        <img
            src={rawadd.plugin_url + "/assets/images/icon-20x20.png"}
            alt={__("Learn Press")}
        />
    ),
});*/
/******/ })()
;
//# sourceMappingURL=main.js.map