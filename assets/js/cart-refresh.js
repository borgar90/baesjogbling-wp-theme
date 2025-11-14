(function ($) {
  if (!document.body || !window.baesjCartRefresh || !baesjCartRefresh.fragmentsUrl) {
    return;
  }

  var updateIcons = function () {
    $.post(baesjCartRefresh.fragmentsUrl)
      .done(function (response) {
        if (!response || !response.success || !response.data) {
          return;
        }
        if (response.data.utility) {
          var $utility = $('a.cart-icon--utility');
          if ($utility.length) {
            $utility.replaceWith(response.data.utility);
          }
        }
        if (response.data.main) {
          var $main = $('a.cart-icon--main');
          if ($main.length) {
            $main.replaceWith(response.data.main);
          }
        }
      });
  };

  var events = 'updated_wc_div updated_cart_totals cart_page_refreshed removed_from_cart added_to_cart';
  $(document.body).on(events, updateIcons);

  $(document).ajaxComplete(function (event, xhr, settings) {
    if (!settings || !settings.url) {
      return;
    }
    if (settings.url.indexOf('wc-ajax=update_cart') !== -1 ||
        settings.url.indexOf('wc-ajax=remove_from_cart') !== -1 ||
        settings.url.indexOf('wc-ajax=apply_coupon') !== -1 ||
        settings.url.indexOf('wc-ajax=remove_coupon') !== -1) {
      updateIcons();
    }
  });
})(jQuery);
