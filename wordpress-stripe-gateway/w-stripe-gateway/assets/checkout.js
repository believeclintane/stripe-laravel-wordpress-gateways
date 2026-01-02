jQuery(document).on('click', '.hsg-pay-btn', function () {
  const btn = jQuery(this);
  const originalText = btn.text();
  const amount = btn.data('amount');
  const currency = btn.data('currency');

  btn.prop('disabled', true).text('Redirecting...');

  jQuery.post(HSG.ajax_url, {
    action: 'hsg_create_session',
    nonce: HSG.nonce,
    amount: amount,
    currency: currency
  })
    .done((res) => {
      if (res && res.success && res.data && res.data.checkout_url) {
        window.location.href = res.data.checkout_url;
      } else {
        alert('Could not start checkout.');
        btn.prop('disabled', false).text(originalText);
      }
    })
    .fail((xhr) => {
      const msg = xhr.responseJSON?.data?.message || 'Checkout failed.';
      alert(msg);
      btn.prop('disabled', false).text(originalText);
    });
});
