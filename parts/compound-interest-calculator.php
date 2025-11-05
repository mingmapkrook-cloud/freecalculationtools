<style>
#calculator.user-calculator-name-here {
  background: #ffffff;
  border-radius: 5px;
  box-shadow: 0 8px 22px rgba(0,0,0,0.06);
  padding: 20px;
  max-width: 880px;
  margin: 0 auto;
  font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
}

.cic-header h2 {
  margin: 0 0 6px;
  font-size: 24px;
  line-height: 1.25;
}
.cic-sub {
  color: #5a5f6d;
  margin: 0 0 16px;
}

.cic-form {
  display: grid;
  gap: 14px;
  text-align: left;
}
.cic-row {
  display: grid;
  gap: 6px;
}
.cic-grid-2 {
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}

.cic-form label {
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
  color: #1f2533;
}

.cic-help {
  display: inline-flex;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  background: #086AD838;
  color: #086AD8;
  cursor: help;
}

.cic-form input,
.cic-form select {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #e6e8ef;
  border-radius: 6px;
  outline: none;
  font-size: 14px;
  color: #1f2533;
  background: #fff;
}
.cic-form input:focus,
.cic-form select:focus {
  border-color: #086AD8;
  box-shadow: 0 0 0 3px rgba(8,106,216,0.12);
}

.cic-actions {
  display: flex;
  gap: 10px;
  margin-top: 8px;
  flex-wrap: wrap;
}
.cic-btn,
.cic-btn-alt {
  border: none;
  border-radius: 10px;
  padding: 10px 16px;
  cursor: pointer;
  transition: all .2s ease;
  font-weight: 600;
}
.cic-btn {
  background: #086AD838;
  color: #000;
}
.cic-btn:hover {
  background: #086AD859;
}
.cic-btn:active {
  transform: translateY(1px);
}

.cic-btn-alt {
  background: #086AD8;
  color: #fff;
}
.cic-btn-alt:hover {
  background: #086AD859;
  color: #000;
}

.cic-note {
  font-size: 12px;
  color: #6a7280;
  margin-top: -4px;
}

.cic-results {
  margin-top: 18px;
  display: grid;
  gap: 12px;
  grid-template-columns: repeat(4, minmax(0, 1fr));
}
.cic-card {
  background: #fff;
  border: 1px solid #eef0f5;
  border-radius: 12px;
  padding: 14px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.05);
  text-align: left;
}
.cic-card-title {
  color: #6a7280;
  font-size: 12px;
  margin-bottom: 6px;
}
.cic-value {
  font-size: 20px;
  font-weight: 700;
}

.cic-tools {
  margin: 16px 0 6px;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.cic-table-wrap {
  margin-top: 12px;
  text-align: left;
}
.cic-table-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.cic-table-head h3 {
  margin: 0;
  font-size: 18px;
}
.cic-table-legend {
  display: flex;
  gap: 14px;
  font-size: 12px;
  color: #6a7280;
}
.cic-table-legend .dot {
  display: inline-block;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  margin-right: 6px;
}
.cic-table-legend .start { background: #086AD8; }
.cic-table-legend .contrib { background: #086AD859; }
.cic-table-legend .interest { background: #086AD838; }

.cic-table-scroll {
  max-height: 360px;
  border: 1px solid #eef0f5;
  border-radius: 12px;
  overflow: auto;
  margin-top: 10px;
}
.cic-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
}
.cic-table th,
.cic-table td {
  padding: 10px;
  border-bottom: 1px solid #f2f3f7;
  white-space: nowrap;
  text-align: right;
}
.cic-table th:first-child,
.cic-table td:first-child {
  text-align: left;
}
.cic-table thead th {
  position: sticky;
  top: 0;
  background: #fff;
  z-index: 1;
}

@media (max-width: 900px) {
  .cic-grid-2 {
    grid-template-columns: 1fr;
  }
  .cic-results {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 520px) {
  .cic-results {
    grid-template-columns: 1fr;
  }
  .cic-table-head {
    flex-direction: column;
    align-items: flex-start;
  }
}
</style>

<script>
jQuery(function ($) {
  const formatCurrency = (value, currency) => {
    if (typeof value !== 'number' || !isFinite(value)) return '—';
    const decimals = Math.abs(value) < 1 ? 4 : 2;
    return `${currency}${value.toLocaleString(undefined, {
      minimumFractionDigits: decimals,
      maximumFractionDigits: decimals
    })}`;
  };

  const clampInt = (val) => {
    const num = Number(val);
    if (!Number.isFinite(num)) return 0;
    return Math.max(0, Math.floor(num));
  };

  const normalizeMonths = (yearsInput, monthsInput) => {
    let years = clampInt(yearsInput);
    let months = clampInt(monthsInput);
    if (months > 11) {
      years += Math.floor(months / 12);
      months = months % 12;
    }
    return {
      years,
      months,
      total: years * 12 + months
    };
  };

  const validateInputs = (principal, rate, months, contribAmount, contribFreq) => {
    const errors = [];
    if (principal <= 0 && contribAmount <= 0) {
      errors.push('Enter an initial investment or a contribution amount greater than 0.');
    }
    if (rate < 0 || rate > 100) {
      errors.push('Interest rate must be between 0 and 100.');
    }
    if (months <= 0) {
      errors.push('Investment duration must be at least one month.');
    }
    if (contribFreq !== 'none' && contribAmount <= 0) {
      errors.push('Contribution amount must be greater than 0 when a frequency is selected.');
    }
    return errors;
  };

  const calculateGrowth = (principal, annualRate, compPerYear, totalMonths, contribution, contribFreq, contribTiming) => {
    const rows = [];
    let balance = principal;
    let totalInterest = 0;
    let totalContributions = 0;

    const monthlyRate = annualRate <= 0 || compPerYear <= 0
      ? 0
      : Math.pow(1 + (annualRate / 100) / compPerYear, compPerYear / 12) - 1;

    const createRow = (yearNumber, startBalance) => ({
      year: yearNumber,
      startBalance,
      contributions: 0,
      interest: 0,
      endBalance: startBalance
    });

    rows[0] = createRow(1, balance);

    for (let month = 0; month < totalMonths; month++) {
      const yearIndex = Math.floor(month / 12);
      if (!rows[yearIndex]) {
        rows[yearIndex] = createRow(yearIndex + 1, balance);
      }

      let contributionThisMonth = 0;
      if (contribFreq === 'monthly') {
        contributionThisMonth = contribution;
      } else if (contribFreq === 'yearly' && ((month + 1) % 12 === 0)) {
        contributionThisMonth = contribution;
      }

      if (contribTiming === 'start' && contributionThisMonth > 0) {
        balance += contributionThisMonth;
        totalContributions += contributionThisMonth;
        rows[yearIndex].contributions += contributionThisMonth;
      }

      let interestEarned = monthlyRate > 0 ? balance * monthlyRate : 0;
      balance += interestEarned;
      totalInterest += interestEarned;
      rows[yearIndex].interest += interestEarned;

      if (contribTiming === 'end' && contributionThisMonth > 0) {
        balance += contributionThisMonth;
        totalContributions += contributionThisMonth;
        rows[yearIndex].contributions += contributionThisMonth;
      }

      rows[yearIndex].endBalance = balance;

      const endOfYear = ((month + 1) % 12 === 0) || month === totalMonths - 1;
      if (endOfYear && month < totalMonths - 1) {
        const nextIndex = Math.floor((month + 1) / 12);
        rows[nextIndex] = createRow(nextIndex + 1, balance);
      }
    }

    return {
      futureValue: balance,
      totalInterest,
      totalContributions,
      rows
    };
  };

  const renderResults = (summary, currency, principal) => {
    $('#cic-future').text(formatCurrency(summary.futureValue, currency));
    $('#cic-interest').text(formatCurrency(summary.totalInterest, currency));
    $('#cic-contrib-total').text(formatCurrency(summary.totalContributions, currency));
    $('#cic-deposits').text(formatCurrency(principal + summary.totalContributions, currency));
  };

  const renderTable = (rows, currency) => {
    const $tbody = $('#cic-tbody');
    $tbody.empty();
    const frag = document.createDocumentFragment();

    rows.forEach((row) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${row.year}</td>
        <td>${formatCurrency(row.startBalance, currency)}</td>
        <td>${formatCurrency(row.contributions, currency)}</td>
        <td>${formatCurrency(row.interest, currency)}</td>
        <td>${formatCurrency(row.endBalance, currency)}</td>
      `;
      frag.appendChild(tr);
    });

    if ($tbody[0]) {
      $tbody[0].appendChild(frag);
    }
  };

  const downloadCSV = (rows) => {
    if (!rows || !rows.length) return;
    const head = ['Year', 'Starting Balance', 'Contributions', 'Interest Earned', 'Ending Balance'];
    const lines = [head.join(',')].concat(rows.map((row) => [
      row.year,
      row.startBalance,
      row.contributions,
      row.interest,
      row.endBalance
    ].join(',')));

    const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'compound-interest-summary.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  };

  const calculate = () => {
    const currency = $('#cic-currency').val() || '$';
    const principal = Number($('#cic-principal').val()) || 0;
    const rate = Number($('#cic-rate').val()) || 0;
    const compPerYear = Number($('#cic-compounding').val()) || 1;
    const normalized = normalizeMonths($('#cic-years').val(), $('#cic-months').val());
    const contribution = Number($('#cic-contribution').val()) || 0;
    const contribFreq = $('#cic-contrib-frequency').val();
    const contribTiming = $('#cic-contrib-timing').val();

    $('#cic-years').val(normalized.years);
    $('#cic-months').val(normalized.months);

    const errors = validateInputs(principal, rate, normalized.total, contribution, contribFreq);
    if (errors.length) {
      alert(errors.join('\n'));
      return null;
    }

    const summary = calculateGrowth(
      principal,
      rate,
      compPerYear,
      normalized.total,
      contribution,
      contribFreq,
      contribTiming
    );

    renderResults(summary, currency, principal);
    renderTable(summary.rows, currency);

    if ($('#cic-table-wrap').is('[hidden]') && summary.rows.length) {
      $('#cic-toggle-table').text('Show Growth Table');
    }

    return summary;
  };

  $('#cic-calc').on('click', () => {
    calculate();
  });

  $('#cic-reset').on('click', () => {
    $('.cic-form')[0].reset();
    $('#cic-future, #cic-interest, #cic-contrib-total, #cic-deposits').text('—');
    $('#cic-tbody').empty();
    $('#cic-table-wrap').attr('hidden', true);
    $('#cic-toggle-table').text('Show Growth Table');
  });

  $('#cic-toggle-table').on('click', function () {
    const wrap = $('#cic-table-wrap');
    const hidden = wrap.is('[hidden]');
    if (hidden) {
      if (!$('#cic-tbody').children().length) {
        const summary = calculate();
        if (!summary) return;
      }
      wrap.removeAttr('hidden');
      $(this).text('Hide Growth Table');
    } else {
      wrap.attr('hidden', true);
      $(this).text('Show Growth Table');
    }
  });

  $('#cic-download-csv').on('click', () => {
    const summary = calculate();
    if (summary && summary.rows?.length) {
      downloadCSV(summary.rows);
    }
  });

  $('.cic-help').on('focus mouseenter', function () {
    $(this).attr('title', $(this).attr('aria-label'));
  });
});
</script>
