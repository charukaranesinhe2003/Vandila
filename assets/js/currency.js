(function () {
  const config = window.VandilaCurrency || {};
  const endpoint = config.endpoint || 'api_currency.php';
  const storageKey = 'vandila_currency';
  let state = {
    currency: config.currency || 'LKR',
    rates: config.rates || { LKR: 1 },
    supported: config.supported || { LKR: { symbol: 'LKR', decimals: 0 } }
  };

  function normalizeCurrency(code) {
    code = String(code || 'LKR').toUpperCase();
    return state.supported[code] ? code : 'LKR';
  }

  function formatFromLkr(lkr, currency) {
    currency = normalizeCurrency(currency || state.currency);
    const meta = state.supported[currency] || state.supported.LKR || { symbol: currency, decimals: 0 };
    const rate = currency === 'LKR' ? 1 : Number(state.rates[currency] || 1);
    const amount = Number(lkr || 0) * rate;
    const decimals = Number(meta.decimals || 0);
    return `${meta.symbol || currency} ${amount.toLocaleString('en-US', {
      minimumFractionDigits: decimals,
      maximumFractionDigits: decimals
    })}`;
  }

  function updatePrices(root) {
    (root || document).querySelectorAll('[data-lkr]').forEach((node) => {
      node.textContent = formatFromLkr(node.dataset.lkr, state.currency);
    });
    document.dispatchEvent(new CustomEvent('vandila:currency-updated', {
      detail: { currency: state.currency, rates: state.rates, supported: state.supported }
    }));
  }

  async function loadCurrency(currency, refresh) {
    currency = normalizeCurrency(currency || localStorage.getItem(storageKey) || state.currency);
    const response = await fetch(endpoint + (refresh ? '?refresh=1' : ''), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ currency, refresh: !!refresh })
    });
    const data = await response.json();
    if (!data.success) {
      throw new Error(data.error || 'Currency update failed');
    }
    state.currency = normalizeCurrency(data.currency);
    state.rates = data.rates || state.rates;
    state.supported = data.supported || state.supported;
    localStorage.setItem(storageKey, state.currency);
    document.querySelectorAll('[data-currency-select]').forEach((select) => {
      select.value = state.currency;
    });
    updatePrices(document);
    return state;
  }

  function initSelectors() {
    document.querySelectorAll('[data-currency-select]').forEach((select) => {
      select.value = normalizeCurrency(localStorage.getItem(storageKey) || state.currency);
      select.addEventListener('change', () => {
        loadCurrency(select.value, false).catch(() => updatePrices(document));
      });
    });
  }

  window.VandilaCurrencyApi = {
    getState: () => state,
    formatFromLkr,
    updatePrices,
    setCurrency: (currency) => loadCurrency(currency, false)
  };

  document.addEventListener('DOMContentLoaded', () => {
    initSelectors();
    loadCurrency(localStorage.getItem(storageKey) || state.currency, false).catch(() => updatePrices(document));
  });
})();
