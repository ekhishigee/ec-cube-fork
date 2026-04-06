/* カスタマイズ用Javascript */
(function (window) {
    if (!window.eccube || typeof window.eccube.checkStock !== 'function') {
        return;
    }

    function getClassCategory(productId, classcatId1, classcatId2) {
        var resolvedClasscatId2 = classcatId2 ? classcatId2 : '';
        if (window.eccube.hasOwnProperty('productsClassCategories')) {
            if (!window.eccube.productsClassCategories[productId] || !window.eccube.productsClassCategories[productId][classcatId1]) {
                return null;
            }

            return window.eccube.productsClassCategories[productId][classcatId1]['#' + resolvedClasscatId2] || null;
        }

        if (!window.eccube.classCategories || typeof window.eccube.classCategories[classcatId1] === 'undefined') {
            return null;
        }

        return window.eccube.classCategories[classcatId1]['#' + resolvedClasscatId2] || null;
    }

    var originalCheckStock = window.eccube.checkStock;
    window.eccube.checkStock = function ($form, productId, classcatId1, classcatId2) {
        originalCheckStock.call(this, $form, productId, classcatId1, classcatId2);

        if (window.eccubeUseTaxIncludedPrice) {
            return;
        }

        var classcat = getClassCategory(productId, classcatId1, classcatId2);
        if (!classcat) {
            return;
        }

        var $price01 = $form.parent().find('.price01-default').first();
        if ($price01.length && classcat.price01_with_currency) {
            $price01.text(classcat.price01_with_currency);
        }

        var $price02 = $form.parent().find('.price02-default').first();
        if ($price02.length && classcat.price02_with_currency) {
            $price02.text(classcat.price02_with_currency);
        }
    };
})(window);
