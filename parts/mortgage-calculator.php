<style>
/* Wrapper */
#calculator.user-calculator-name-here {
  background: #ffffff;
  border-radius: 5px;
  box-shadow: 0 8px 22px rgba(0,0,0,0.06);
  padding: 18px;
  max-width: 880px;
  margin: 0 auto;
  font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
}

/* Header */
.mcalc-header h2 {
  margin: 0 0 4px;
  font-size: 22px;
  line-height: 1.2;
}
.mcalc-sub { color: #5a5f6d; margin: 0 0 12px; }

/* Form */
.mcalc-form { display: grid; gap: 12px; }
.mcalc-row { display: grid; gap: 6px; }
.mcalc-grid-2 { grid-template-columns: 1fr 1fr; gap: 12px; }

.mcalc-form label {
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
}
.mcalc-help {
  display: inline-flex;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  background: #086AD838; /* static button background */
  cursor: help;
}

.mcalc-form input,
.mcalc-form select {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #e6e8ef;
  border-radius: 6px;
  outline: none;
  font-size: 14px;
  background: #fff;
}
.mcalc-form input:focus,
.mcalc-form select:focus {
  border-color: #086AD8;
  box-shadow: 0 0 0 3px rgba(8,106,216,0.12);
}

/* Buttons */
.mcalc-actions { display: flex; gap: 10px; margin-top: 6px; flex-wrap: wrap; }
.mcalc-btn, .mcalc-btn-alt {
  border: none;
  border-radius: 10px;
  padding: 10px 14px;
  cursor: pointer;
  transition: all .2s ease;
  font-weight: 600;
}
.mcalc-btn {
  background: #086AD838; /* static */
  color: #000;
}
.mcalc-btn:hover { background: #086AD859; } /* hover */
.mcalc-btn:active { transform: translateY(1px); }

.mcalc-btn-alt {
  background: #086AD8; /* primary */
  color: #fff;
}
.mcalc-btn-alt:hover { background: #086AD859; color:#000; }

.mcalc-note { color:#6a7280; font-size: 12px; }

/* Result cards */
.mcalc-results {
  margin-top: 14px;
  display: grid;
  gap: 10px;
  grid-template-columns: repeat(4, 1fr);
}
.mcalc-card {
  background: #fff;
  border: 1px solid #eef0f5;
  border-radius: 10px;
  padding: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}
.mcalc-card-title { color:#6a7280; font-size:12px; margin-bottom:6px; }
.mcalc-value { font-size:18px; font-weight:700; }

/* Tools */
.mcalc-tools { display:flex; gap:10px; margin: 12px 0 4px; flex-wrap: wrap; }

/* Schedule */
.mcalc-schedule-wrap { margin-top: 8px; }
.mcalc-schedule-head { display:flex; align-items:center; justify-content:space-between; gap: 10px; }
.mcalc-schedule-legend { display:flex; gap:12px; color:#6a7280; font-size:12px; }
.mcalc-schedule-legend .dot {
  display:inline-block; width:10px; height:10px; border-radius:50%;
  vertical-align:middle; margin-right:6px;
}
.mcalc-schedule-legend .principal { background:#086AD8; }
.mcalc-schedule-legend .interest { background:#086AD859; }
.mcalc-schedule-legend .balance { background:#086AD838; }

.mcalc-table-scroll { max-height: 360px; overflow:auto; border:1px solid #eef0f5; border-radius:10px; }
.mcalc-table { width:100%; border-collapse: collapse; font-size: 13px; }
.mcalc-table th, .mcalc-table td { padding:10px; border-bottom:1px solid #f2f3f7; text-align: right; white-space: nowrap; }
.mcalc-table th:first-child, .mcalc-table td:first-child,
.mcalc-table th:nth-child(2), .mcalc-table td:nth-child(2) { text-align: left; }
.mcalc-table thead th {
  position: sticky; top: 0; background: #fff; z-index: 1;
}

/* Responsive */
@media (max-width: 900px) {
  .mcalc-results { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 520px) {
  .mcalc-grid-2 { grid-template-columns: 1fr; }
  .mcalc-results { grid-template-columns: 1fr; }
}

</style>

<script>
// WordPress-safe jQuery usage (noConflict)
jQuery(function ($) {
  const fmt = (val, currency) => {
    if (isNaN(val) || !isFinite(val)) return '—';
    const abs = Math.abs(val);
    const decimals = abs < 1 && abs !== 0 ? 4 : 2;
    return `${currency}${Number(val).toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals })}`;
  };

  const monthsBetween = (years, months) => {
    const y = Number(years || 0);
    const m = Number(months || 0);
    return (y * 12) + m;
  };

  const validateInputs = (P, r, months) => {
    let msgs = [];
    if (P <= 0) msgs.push('Loan amount must be greater than 0.');
    if (r < 0 || r > 100) msgs.push('Interest rate must be between 0 and 100.');
    if (months <= 0) msgs.push('Loan term must be greater than 0 months.');
    return msgs;
  };

  const computeSchedule = (P, annualRatePct, nMonths, extra, startYM) => {
    const r = (annualRatePct / 100) / 12; // monthly rate
    // Standard payment without extra (if r===0, handle separately)
    const basePayment = r === 0 ? (P / nMonths) : (P * r) / (1 - Math.pow(1 + r, -nMonths));
    const rows = [];
    let balance = P;
    let monthIdx = 0;

    // Start date handling
    let year = null, month = null; // 1-12
    if (startYM) {
      const [yStr, mStr] = startYM.split('-');
      year = Number(yStr);
      month = Number(mStr); // 1..12
    }

    while (balance > 0 && monthIdx < nMonths + 6000) { // safety cap
      const interest = r === 0 ? 0 : balance * r;
      let principal = basePayment - interest;
      let totalPayment = basePayment + (extra || 0);

      // If last payment would overpay, cap it:
      if (principal + interest + (extra || 0) > balance + interest) {
        totalPayment = balance + interest;
        principal = balance; // all remaining principal
      } else {
        principal = principal + (extra || 0);
      }

      balance = Math.max(0, balance - principal);

      // Date formatting
      let labelDate = '';
      if (year && month) {
        const d = new Date(year, month - 1 + monthIdx, 1);
        const mo = `${(d.getMonth() + 1).toString().padStart(2, '0')}`;
        labelDate = `${d.getFullYear()}-${mo}`;
      } else {
        labelDate = `Month ${monthIdx + 1}`;
      }

      rows.push({
        idx: monthIdx + 1,
        date: labelDate,
        payment: totalPayment,
        principal: principal,
        interest: totalPayment - principal,
        extra: extra || 0,
        balance: balance
      });

      monthIdx++;
      if (balance <= 0.0000001) { balance = 0; break; }
    }

    const totalPaid = rows.reduce((s, r) => s + r.payment, 0);
    const totalInterest = rows.reduce((s, r) => s + r.interest, 0);

    return {
      basePayment,
      rows,
      totalPaid,
      totalInterest,
      monthsTaken: rows.length
    };
  };

  const fillResults = (calc, currency) => {
    $('#mcalc-monthly').text(fmt(calc.basePayment, currency));
    $('#mcalc-total-interest').text(fmt(calc.totalInterest, currency));
    $('#mcalc-total-paid').text(fmt(calc.totalPaid, currency));

    const years = Math.floor(calc.monthsTaken / 12);
    const months = calc.monthsTaken % 12;
    $('#mcalc-paid-off').text(
      years > 0 ? `${years} yr ${months} mo` : `${months} mo`
    );
  };

  const renderTable = (rows, currency) => {
    const $tbody = $('#mcalc-tbody');
    $tbody.empty();
    const frag = document.createDocumentFragment();

    rows.forEach(r => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${r.idx}</td>
        <td>${r.date}</td>
        <td>${fmt(r.payment, currency)}</td>
        <td>${fmt(r.principal, currency)}</td>
        <td>${fmt(r.interest, currency)}</td>
        <td>${fmt(r.extra, currency)}</td>
        <td>${fmt(r.balance, currency)}</td>
      `;
      frag.appendChild(tr);
    });

    $tbody[0].appendChild(frag);
  };

  const downloadCSV = (rows) => {
    if (!rows || !rows.length) return;
    const head = ['#','Date','Payment','Principal','Interest','Extra','Balance'];
    const lines = [head.join(',')].concat(
      rows.map(r => [
        r.idx, r.date, r.payment, r.principal, r.interest, r.extra, r.balance
      ].join(','))
    );
    const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = 'mortgage-amortization.csv';
    document.body.appendChild(a); a.click();
    document.body.removeChild(a); URL.revokeObjectURL(url);
  };

  const calculate = () => {
    const currency = $('#mcalc-currency').val() || '$';
    const P = Number($('#mcalc-principal').val());
    const rate = Number($('#mcalc-rate').val());
    const years = Number($('#mcalc-term-years').val());
    const months = Number($('#mcalc-term-months').val());
    const extra = Number($('#mcalc-extra').val()) || 0;
    const start = $('#mcalc-start').val(); // yyyy-mm or ""

    // Normalize months
    let nMonths = monthsBetween(years, months);
    if (!nMonths && years > 0) nMonths = years * 12;

    const errors = validateInputs(P, rate, nMonths);
    if (errors.length) {
      alert(errors.join('\n'));
      return null;
    }

    const result = computeSchedule(P, rate, nMonths, extra, start || null);
    fillResults(result, currency);
    renderTable(result.rows, currency);

    // Ensure schedule toggle label makes sense
    if ($('#mcalc-schedule-wrap').is('[hidden]') && result.rows.length) {
      $('#mcalc-toggle-schedule').text('Show Amortization');
    }
    return result;
  };

  // Events
  $('#mcalc-calc').on('click', function () {
    calculate();
  });

  $('#mcalc-reset').on('click', function () {
    $('.mcalc-form')[0].reset();
    $('#mcalc-monthly, #mcalc-total-interest, #mcalc-total-paid, #mcalc-paid-off').text('—');
    $('#mcalc-tbody').empty();
    $('#mcalc-schedule-wrap').attr('hidden', true);
    $('#mcalc-toggle-schedule').text('Show Amortization');
  });

  $('#mcalc-toggle-schedule').on('click', function () {
    const wrap = $('#mcalc-schedule-wrap');
    const hidden = wrap.is('[hidden]');
    if (hidden) {
      // If empty, run a calc first
      if (!$('#mcalc-tbody').children().length) {
        const res = calculate();
        if (!res) return;
      }
      wrap.removeAttr('hidden');
      $(this).text('Hide Amortization');
    } else {
      wrap.attr('hidden', true);
      $(this).text('Show Amortization');
    }
  });

  $('#mcalc-download-csv').on('click', function () {
    // Ensure we have latest rows
    const res = calculate();
    if (res && res.rows?.length) downloadCSV(res.rows);
  });

  // Keyboard help bubbles (basic)
  $('.mcalc-help').on('focus mouseenter', function () {
    $(this).attr('title', $(this).attr('aria-label'));
  });
});

</script>