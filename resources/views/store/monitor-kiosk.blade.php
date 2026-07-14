<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>Monitoring Kiosk</title>
  <style>
    * { box-sizing: border-box; }
    html, body {
      margin: 0;
      padding: 0;
      min-height: 100%;
      width: 100%;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background: #f4f5f9;
      color: #3b4253;
    }

    #monitor-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: .75rem 1.25rem;
      background: #10121a;
      color: #fff;
    }

    #monitor-header h1 {
      font-size: 1.1rem;
      margin: 0;
      font-weight: 600;
    }

    #monitor-device-label {
      font-size: .8rem;
      color: rgba(255, 255, 255, .55);
    }

    #monitor-tabs {
      display: flex;
      gap: .5rem;
      padding: .75rem 1.25rem 0;
      background: #fff;
      border-bottom: 1px solid #e4e7ec;
    }

    #monitor-tabs button {
      border: 0;
      background: transparent;
      padding: .6rem 1rem;
      font-size: .9rem;
      font-weight: 600;
      color: #6e6b7b;
      cursor: pointer;
      border-bottom: 3px solid transparent;
    }

    #monitor-tabs button.active {
      color: #7367f0;
      border-bottom-color: #7367f0;
    }

    #monitor-board-content {
      padding: 1rem 1.25rem;
    }

    .monitor-pane { display: none; }
    .monitor-pane.active { display: block; }

    .monitor-empty {
      text-align: center;
      color: #999;
      padding: 3rem 1rem;
      font-size: .95rem;
    }

    .monitor-section-title {
      font-size: 1rem;
      font-weight: 700;
      margin: 0 0 .5rem;
    }

    .monitor-table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      margin-bottom: 1.5rem;
      font-size: .82rem;
    }

    .monitor-table th, .monitor-table td {
      border: 1px solid #e4e7ec;
      padding: .45rem .6rem;
      text-align: left;
      white-space: nowrap;
    }

    .monitor-table th {
      background: #f8f9fb;
      font-weight: 700;
    }

    /* Same status color palette as booking.blade.php's .booking-card-status.X
       / .booking-card.X rules — copied, not shared, so this standalone kiosk
       page never depends on the interactive Booking page being loaded. */
    .monitor-status-badge {
      display: inline-block;
      padding: .15rem .5rem;
      border-radius: 1rem;
      font-size: .74rem;
      font-weight: 600;
      color: #fff;
      background: #6c757d;
    }
    .monitor-status-badge.booked { background: #6C757D; }
    .monitor-status-badge.confirmed { background: #FFC107; color: #3b4253; }
    .monitor-status-badge.checked-in { background: #7367F0; }
    .monitor-status-badge.waiting-therapist { background: #FF9F43; }
    .monitor-status-badge.in-service { background: #2196F3; }
    .monitor-status-badge.service-completed { background: #20C997; }
    .monitor-status-badge.ready-payment { background: #FD7E14; }
    .monitor-status-badge.invoice-generated { background: #495057; }
    .monitor-status-badge.partially-paid { background: #E0A800; }
    .monitor-status-badge.paid { background: #28C76F; }
    .monitor-status-badge.closed { background: #6C757D; }
    .monitor-status-badge.cancelled { background: #EA5455; }
    .monitor-status-badge.no-show { background: #842029; }

    #monitor-connection-banner {
      display: none;
      background: #ea5455;
      color: #fff;
      text-align: center;
      padding: .5rem;
      font-size: .85rem;
    }

    /* Category tab bar — same look as .booking-main-category-tabs */
    .monitor-category-tabs {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: .35rem;
      margin-bottom: .75rem;
    }

    .monitor-category-tab {
      border: 0;
      background: transparent;
      color: #3b4253;
      min-width: 110px;
      text-align: center;
      font-weight: 600;
      font-size: .85rem;
      padding: .55rem .85rem;
      position: relative;
      cursor: pointer;
    }

    .monitor-category-tab.active {
      color: #6259ca;
    }

    .monitor-category-tab.active::after {
      content: "";
      position: absolute;
      left: .85rem;
      right: .85rem;
      bottom: 0;
      height: 3px;
      background: #6259ca;
    }

    .monitor-category-tab .badge {
      display: inline-block;
      padding: .15rem .45rem;
      border-radius: 1rem;
      font-size: .68rem;
      font-weight: 700;
      background: #e4e7ec;
      color: #6e6b7b;
      margin-left: .25rem;
    }

    .monitor-category-dot {
      display: none;
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #28c76f;
      margin-right: .3rem;
      vertical-align: middle;
    }

    .monitor-category-dot.active { display: inline-block; }

    .monitor-grid-section { display: none; }
    .monitor-grid-section.active { display: block; }

    /* Grid + card styling — same colors/typography as booking.blade.php's
       .booking-calendar-shell / .booking-card rules, duplicated rather
       than shared for the same standalone-page reason as above. */
    .monitor-grid-shell {
      border: 1px solid #ddd;
      border-radius: 4px;
      overflow: auto;
      max-height: 70vh;
      background: #fff;
      margin-bottom: 1.5rem;
    }

    .monitor-grid-table {
      border-collapse: separate;
      border-spacing: 0;
      table-layout: fixed;
      min-width: max-content;
    }

    .monitor-grid-table th, .monitor-grid-table td {
      border-right: 1px solid #e4e7ec;
      border-bottom: 1px solid #e4e7ec;
      vertical-align: top;
      padding: 4px;
    }

    .monitor-grid-table .monitor-time-cell {
      width: 90px;
      min-width: 90px;
      max-width: 90px;
      position: sticky;
      left: 0;
      background: #fff;
      text-align: center;
      font-size: .74rem;
      white-space: nowrap;
      z-index: 2;
    }

    .monitor-grid-table thead th {
      width: 220px;
      min-width: 220px;
      max-width: 220px;
      background: #f8f9fb;
      font-size: .8rem;
      position: sticky;
      top: 0;
      z-index: 1;
    }

    .monitor-booking-card {
      background: #ffffff;
      border: 1px solid #dbeafe;
      border-left: 4px solid #3b82f6;
      border-radius: 6px;
      padding: 6px 8px;
      font-size: 12px;
      margin-bottom: 4px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .monitor-booking-card.booked { border-left-color: #6C757D; }
    .monitor-booking-card.confirmed { border-left-color: #FFC107; }
    .monitor-booking-card.checked-in { border-left-color: #7367F0; }
    .monitor-booking-card.waiting-therapist { border-left-color: #FF9F43; }
    .monitor-booking-card.in-service { border-left-color: #2196F3; }
    .monitor-booking-card.service-completed { border-left-color: #20C997; }
    .monitor-booking-card.ready-payment { border-left-color: #FD7E14; }
    .monitor-booking-card.invoice-generated { border-left-color: #495057; }
    .monitor-booking-card.partially-paid { border-left-color: #E0A800; }
    .monitor-booking-card.paid { border-left-color: #28C76F; }
    .monitor-booking-card.closed { border-left-color: #6C757D; }
    .monitor-booking-card.cancelled { border-left-color: #EA5455; }
    .monitor-booking-card.no-show { border-left-color: #842029; }

    .monitor-booking-card .header-line {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .35rem;
      font-size: 11px;
      font-weight: 700;
    }

    .monitor-booking-card .code {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .monitor-booking-card .status-text {
      flex-shrink: 0;
      color: #6c757d;
    }
    .monitor-booking-card .status-text.booked { color: #6c757d; }
    .monitor-booking-card .status-text.confirmed { color: #FFC107; }
    .monitor-booking-card .status-text.checked-in { color: #6F42C1; }
    .monitor-booking-card .status-text.waiting-therapist { color: #FFC107; }
    .monitor-booking-card .status-text.in-service { color: #2196F3; }
    .monitor-booking-card .status-text.service-completed { color: #20C997; }
    .monitor-booking-card .status-text.ready-payment { color: #FD7E14; }
    .monitor-booking-card .status-text.invoice-generated { color: #495057; }
    .monitor-booking-card .status-text.partially-paid { color: #E0A800; }
    .monitor-booking-card .status-text.paid { color: #198754; }
    .monitor-booking-card .status-text.closed { color: #6C757D; }
    .monitor-booking-card .status-text.cancelled { color: #DC3545; }
    .monitor-booking-card .status-text.no-show { color: #842029; }

    .monitor-booking-card .client-name {
      display: block;
      font-size: 12px;
      font-weight: 700;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .monitor-booking-card .meta-line {
      display: flex;
      justify-content: space-between;
      font-size: 11px;
      color: #6c757d;
    }

    /* Avatar circle for a therapist's initial — same as
       .booking-main-therapist-chip .avatar-dot */
    .monitor-avatar-dot {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #00cfe8;
      color: #fff;
      font-size: .7rem;
      font-weight: 700;
      margin-right: .35rem;
      vertical-align: middle;
    }

    .monitor-hidden { display: none !important; }

    #monitor-date-toolbar {
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .6rem 1.25rem;
      background: #fff;
      border-bottom: 1px solid #e4e7ec;
      flex-wrap: wrap;
    }

    .monitor-date-input-wrap {
      position: relative;
    }

    .monitor-date-input {
      border: 1px solid #d8d6de;
      border-radius: 4px;
      padding: .4rem .6rem;
      font-size: .85rem;
      background: #fff;
      cursor: pointer;
      color: #3b4253;
    }

    .monitor-date-nav-btns {
      display: flex;
      align-items: center;
      gap: .35rem;
    }

    .monitor-nav-btn {
      border: 1px solid #d8d6de;
      background: #fff;
      border-radius: 50%;
      width: 32px;
      height: 32px;
      cursor: pointer;
      color: #6e6b7b;
      font-size: .8rem;
    }

    .monitor-nav-btn:hover {
      background: #f0f2f5;
    }

    .monitor-nav-btn-today {
      width: auto;
      border-radius: 20px;
      padding: 0 .9rem;
      font-weight: 600;
      font-size: .8rem;
    }

    .monitor-date-label {
      font-size: .85rem;
      font-weight: 600;
      color: #3b4253;
    }

    /* Ethiopian date picker popup — same look as booking.blade.php's
       .booking-eth-* rules, duplicated (not shared) and renamed with the
       monitor- prefix used throughout this standalone page. */
    .monitor-eth-calendar-popup {
      display: none;
      position: absolute;
      margin-top: 5px;
      background: #fff;
      border: 1px solid #e0e0e0;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
      border-radius: 12px;
      padding: 12px;
      width: 340px;
      z-index: 10050;
    }

    .monitor-eth-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }

    .monitor-eth-header button {
      background: #f0f2f5;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      cursor: pointer;
    }

    .monitor-eth-header button:hover {
      background: #e4e6e9;
    }

    .monitor-eth-weekdays,
    .monitor-eth-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
    }

    .monitor-eth-weekdays {
      font-weight: 500;
      margin-bottom: 2px;
      font-size: .7rem;
      color: #555;
      text-align: center;
    }

    .monitor-eth-grid {
      gap: 2px;
      padding: 4px;
      background: #f8f9fa;
      border-radius: 8px;
    }

    .monitor-eth-day {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 4px 2px;
      text-align: center;
      cursor: pointer;
      border-radius: 6px;
      font-size: .8rem;
      color: #212529;
      min-height: 40px;
      background: #fff;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .monitor-eth-day:hover:not(.empty) {
      background: #007bff;
      color: #fff;
    }

    .monitor-eth-day-main {
      font-weight: 600;
      font-size: 1rem;
    }

    .monitor-greg-day-small {
      font-size: .65rem;
      color: #555;
      margin-top: 2px;
    }

    .monitor-eth-day.is-today {
      background: #ffe7d6;
      border: 1px solid #ff6b35;
      color: #ff3e00;
      font-weight: 700;
    }

    .monitor-eth-day.is-selected {
      background: #007bff;
      color: #fff;
      font-weight: 700;
    }

    .monitor-eth-day.empty {
      background: transparent;
      cursor: default;
      box-shadow: none;
    }
  </style>
</head>
<body>
  <div id="monitor-connection-banner">Device disabled or token invalid — contact an administrator.</div>

  <div id="monitor-header">
    <h1>Monitoring Kiosk</h1>
    <span id="monitor-device-label">{{ $deviceName ?: 'Unregistered device' }}</span>
  </div>

  <div id="monitor-tabs">
    <button type="button" class="monitor-tab-btn active" data-target="monitor-pane-frontdesk">Frontdesk</button>
    <button type="button" class="monitor-tab-btn" data-target="monitor-pane-assignment">Assignment</button>
    <button type="button" class="monitor-tab-btn" data-target="monitor-pane-therapist">Therapist</button>
  </div>

  <div id="monitor-date-toolbar">
    <div class="monitor-date-nav-btns">
      <button type="button" id="monitor-date-prev" class="monitor-nav-btn" title="Previous day">&#10094;</button>
      <button type="button" id="monitor-date-today" class="monitor-nav-btn monitor-nav-btn-today">Today</button>
      <button type="button" id="monitor-date-next" class="monitor-nav-btn" title="Next day">&#10095;</button>
    </div>
    <div class="monitor-date-input-wrap">
      <input type="text" id="monitor_date_eth_visible" class="monitor-date-input {{ $useEthiopianCalendar ? '' : 'monitor-hidden' }}" placeholder="DD/MM/YYYY" readonly>
      <input type="date" id="monitor_date_native" class="monitor-date-input {{ $useEthiopianCalendar ? 'monitor-hidden' : '' }}">
      <div id="monitor_eth_picker" class="monitor-eth-calendar-popup">
        <div class="monitor-eth-header">
          <button type="button" class="monitor-eth-year-prev" title="Previous Year">&#171;</button>
          <div id="monitor_eth_label_year" style="font-size:1.1rem;font-weight:600;text-align:center;"></div>
          <button type="button" class="monitor-eth-year-next" title="Next Year">&#187;</button>
        </div>
        <div class="monitor-eth-header">
          <button type="button" class="monitor-eth-month-prev" title="Previous Month">&#10094;</button>
          <div id="monitor_eth_label_month" style="font-size:1.1rem;font-weight:600;text-align:center;"></div>
          <button type="button" class="monitor-eth-month-next" title="Next Month">&#10095;</button>
        </div>
        <div class="monitor-eth-weekdays">
          <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
        </div>
        <div id="monitor_eth_grid" class="monitor-eth-grid"></div>
      </div>
    </div>
    <span id="monitor-date-label" class="monitor-date-label"></span>
  </div>

  <div id="monitor-board-content">
    <div class="monitor-empty">Loading…</div>
  </div>

  <script>
    (function () {
      var POLL_INTERVAL_MS = 90000;
      var pollTimer = null;
      var activeTarget = 'monitor-pane-frontdesk';
      var activeSectionByGroup = { frontdesk: 'spa', therapist: 'spa' };
      var monitorDisplayTimezone = @json(config('app.display_timezone', 'Africa/Addis_Ababa'));

      function monitorGetTimezoneParts() {
        var parts = new Intl.DateTimeFormat('en-CA', {
          timeZone: monitorDisplayTimezone,
          year: 'numeric',
          month: '2-digit',
          day: '2-digit'
        }).formatToParts(new Date());

        var lookup = {};
        parts.forEach(function (part) { lookup[part.type] = part.value; });
        return lookup;
      }

      function monitorGetTodayDateString() {
        var parts = monitorGetTimezoneParts();
        return parts.year + '-' + parts.month + '-' + parts.day;
      }

      function monitorPadDate(value) {
        return String(value).padStart(2, '0');
      }

      function monitorEthYearDays(year) {
        return ((year + 1) % 4 === 0) ? 366 : 365;
      }

      function monitorEthMonthDays(year, month) {
        return month === 13 ? (((year + 1) % 4 === 0) ? 6 : 5) : 30;
      }

      function monitorDateFromGregorianString(value) {
        if (!value) {
          return null;
        }

        var parts = value.split('-').map(function (part) { return parseInt(part, 10); });

        if (parts.length !== 3 || parts.some(function (n) { return isNaN(n); })) {
          return null;
        }

        return new Date(parts[0], parts[1] - 1, parts[2]);
      }

      function monitorGregorianStringFromDate(date) {
        return date.getFullYear() + '-' + monitorPadDate(date.getMonth() + 1) + '-' + monitorPadDate(date.getDate());
      }

      var monitorEthEpoch = new Date(1971, 8, 12);
      var monitorEthMonths = [
        'Meskerem', 'Tikimt', 'Hidar', 'Tahsas', 'Tir', 'Yekatit',
        'Megabit', 'Miyazya', 'Ginbot', 'Sene', 'Hamle', 'Nehase', 'Pagume'
      ];
      var monitorEthViewMonth = 1;
      var monitorEthViewYear = 2017;

      function monitorEthiopianToGregorian(ey, em, ed) {
        var daysSinceEpoch = 0;

        for (var year = 1964; year < ey; year++) {
          daysSinceEpoch += monitorEthYearDays(year);
        }

        daysSinceEpoch += ((em - 1) * 30) + (ed - 1);

        var date = new Date(monitorEthEpoch);
        date.setDate(date.getDate() + daysSinceEpoch);
        return date;
      }

      function monitorGregorianToEthiopian(date) {
        var localDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        var days = Math.floor((localDate - monitorEthEpoch) / 86400000);
        var year = 1964;

        while (days >= monitorEthYearDays(year)) {
          days -= monitorEthYearDays(year);
          year++;
        }

        while (days < 0) {
          year--;
          days += monitorEthYearDays(year);
        }

        var month = Math.floor(days / 30) + 1;
        var day = (days % 30) + 1;
        return { year: year, month: month, day: day };
      }

      function monitorFormatEthDate(ethDate) {
        return monitorPadDate(ethDate.day) + '/' + monitorPadDate(ethDate.month) + '/' + ethDate.year;
      }

      var currentMonitorDate = monitorDateFromGregorianString(monitorGetTodayDateString());

      function monitorPositionEthPicker() {
        var picker = document.getElementById('monitor_eth_picker');
        var input = document.getElementById('monitor_date_eth_visible');

        if (!picker || !input) {
          return;
        }

        var rect = input.getBoundingClientRect();
        picker.style.position = 'absolute';
        picker.style.top = (rect.bottom + window.scrollY) + 'px';
        picker.style.left = (rect.left + window.scrollX) + 'px';
        picker.style.zIndex = 10050;
      }

      function monitorRenderEthCalendar() {
        var grid = document.getElementById('monitor_eth_grid');
        var yearLabel = document.getElementById('monitor_eth_label_year');
        var monthLabel = document.getElementById('monitor_eth_label_month');

        if (!grid) {
          return;
        }

        grid.innerHTML = '';

        var firstGregorian = monitorEthiopianToGregorian(monitorEthViewYear, monitorEthViewMonth, 1);
        var todayGregorian = monitorDateFromGregorianString(monitorGetTodayDateString());
        var todayEth = monitorGregorianToEthiopian(todayGregorian);
        var selectedGregorian = currentMonitorDate;

        yearLabel.innerText = monitorEthViewYear + ' - ' + firstGregorian.getFullYear();
        monthLabel.innerText = monitorEthMonths[monitorEthViewMonth - 1] + ' - ' + firstGregorian.toLocaleString('en-US', { month: 'long' });

        for (var i = 0; i < firstGregorian.getDay(); i++) {
          var empty = document.createElement('div');
          empty.className = 'monitor-eth-day empty';
          grid.appendChild(empty);
        }

        var daysInMonth = monitorEthMonthDays(monitorEthViewYear, monitorEthViewMonth);

        for (var day = 1; day <= daysInMonth; day++) {
          (function (day) {
            var cell = document.createElement('div');
            var gregorianDate = monitorEthiopianToGregorian(monitorEthViewYear, monitorEthViewMonth, day);
            var gregorianValue = monitorGregorianStringFromDate(gregorianDate);

            cell.className = 'monitor-eth-day';
            cell.innerHTML =
              '<div class="monitor-eth-day-main">' + day + '</div>' +
              '<div class="monitor-greg-day-small">' + gregorianDate.getDate() + '</div>';

            if (monitorEthViewYear === todayEth.year && monitorEthViewMonth === todayEth.month && day === todayEth.day) {
              cell.classList.add('is-today');
            }

            if (selectedGregorian && gregorianValue === monitorGregorianStringFromDate(selectedGregorian)) {
              cell.classList.add('is-selected');
            }

            cell.addEventListener('click', function () {
              monitorSelectDate(gregorianValue);
              document.getElementById('monitor_eth_picker').style.display = 'none';
            });

            grid.appendChild(cell);
          })(day);
        }
      }

      function monitorToggleEthPicker() {
        var picker = document.getElementById('monitor_eth_picker');
        var currentEth = monitorGregorianToEthiopian(currentMonitorDate);

        monitorEthViewMonth = currentEth.month;
        monitorEthViewYear = currentEth.year;

        if (picker.style.display === 'block') {
          picker.style.display = 'none';
          return;
        }

        monitorPositionEthPicker();
        monitorRenderEthCalendar();
        picker.style.display = 'block';
      }

      function monitorMoveEthMonth(step) {
        monitorEthViewMonth += step;

        if (monitorEthViewMonth > 13) {
          monitorEthViewMonth = 1;
          monitorEthViewYear++;
        }

        if (monitorEthViewMonth < 1) {
          monitorEthViewMonth = 13;
          monitorEthViewYear--;
        }

        monitorRenderEthCalendar();
      }

      function monitorMoveEthYear(step) {
        monitorEthViewYear += step;
        monitorRenderEthCalendar();
      }

      function monitorUpdateDateLabel() {
        var eth = monitorGregorianToEthiopian(currentMonitorDate);
        var ethInput = document.getElementById('monitor_date_eth_visible');
        var nativeInput = document.getElementById('monitor_date_native');
        var label = document.getElementById('monitor-date-label');

        if (ethInput) {
          ethInput.value = monitorFormatEthDate(eth);
        }

        if (nativeInput) {
          nativeInput.value = monitorGregorianStringFromDate(currentMonitorDate);
        }

        if (label) {
          label.innerText = currentMonitorDate.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
        }
      }

      function monitorSelectDate(gregorianValue) {
        currentMonitorDate = monitorDateFromGregorianString(gregorianValue) || new Date();
        monitorUpdateDateLabel();
        poll();
      }

      function applySectionTabs() {
        document.querySelectorAll('.monitor-category-tabs').forEach(function (bar) {
          var group = bar.dataset.tabGroup;
          var buttons = bar.querySelectorAll('.monitor-category-tab');
          var active = activeSectionByGroup[group] || 'spa';
          var hasActive = false;

          buttons.forEach(function (btn) {
            if (btn.dataset.section === active) {
              hasActive = true;
            }
          });

          if (!hasActive && buttons.length) {
            active = buttons[0].dataset.section;
            activeSectionByGroup[group] = active;
          }

          buttons.forEach(function (btn) {
            btn.classList.toggle('active', btn.dataset.section === active);
          });

          var pane = bar.closest('.monitor-pane');
          if (pane) {
            pane.querySelectorAll('.monitor-grid-section').forEach(function (section) {
              section.classList.toggle('active', section.dataset.section === active);
            });
          }
        });

        document.querySelectorAll('.monitor-pane').forEach(function (pane) {
          if (!pane.querySelector('.monitor-category-tabs')) {
            pane.querySelectorAll('.monitor-grid-section').forEach(function (section) {
              section.classList.add('active');
            });
          }
        });
      }

      document.addEventListener('click', function (e) {
        var btn = e.target.closest('.monitor-category-tab');
        if (!btn) {
          return;
        }

        var bar = btn.closest('.monitor-category-tabs');
        var group = bar ? bar.dataset.tabGroup : null;

        if (group) {
          activeSectionByGroup[group] = btn.dataset.section;
        }

        applySectionTabs();
      });

      document.addEventListener('click', function (e) {
        var picker = document.getElementById('monitor_eth_picker');
        if (picker && picker.style.display === 'block' && !e.target.closest('#monitor_eth_picker, #monitor_date_eth_visible')) {
          picker.style.display = 'none';
        }
      });

      window.addEventListener('resize', function () {
        var picker = document.getElementById('monitor_eth_picker');
        if (picker && picker.style.display === 'block') {
          monitorPositionEthPicker();
        }
      });

      window.addEventListener('scroll', function () {
        var picker = document.getElementById('monitor_eth_picker');
        if (picker && picker.style.display === 'block') {
          monitorPositionEthPicker();
        }
      }, true);

      document.getElementById('monitor-date-prev').addEventListener('click', function () {
        currentMonitorDate.setDate(currentMonitorDate.getDate() - 1);
        monitorUpdateDateLabel();
        poll();
      });

      document.getElementById('monitor-date-next').addEventListener('click', function () {
        currentMonitorDate.setDate(currentMonitorDate.getDate() + 1);
        monitorUpdateDateLabel();
        poll();
      });

      document.getElementById('monitor-date-today').addEventListener('click', function () {
        currentMonitorDate = monitorDateFromGregorianString(monitorGetTodayDateString());
        monitorUpdateDateLabel();
        poll();
      });

      document.getElementById('monitor_date_eth_visible').addEventListener('click', monitorToggleEthPicker);

      document.getElementById('monitor_date_native').addEventListener('change', function (e) {
        if (e.target.value) {
          monitorSelectDate(e.target.value);
        }
      });

      document.querySelector('.monitor-eth-month-prev').addEventListener('click', function (e) {
        e.stopPropagation();
        monitorMoveEthMonth(-1);
      });

      document.querySelector('.monitor-eth-month-next').addEventListener('click', function (e) {
        e.stopPropagation();
        monitorMoveEthMonth(1);
      });

      document.querySelector('.monitor-eth-year-prev').addEventListener('click', function (e) {
        e.stopPropagation();
        monitorMoveEthYear(-1);
      });

      document.querySelector('.monitor-eth-year-next').addEventListener('click', function (e) {
        e.stopPropagation();
        monitorMoveEthYear(1);
      });

      monitorUpdateDateLabel();

      function captureToken() {
        var params = new URLSearchParams(window.location.search);
        var urlToken = params.get('token');

        if (urlToken) {
          localStorage.setItem('monitor_kiosk_token', urlToken);
          window.history.replaceState(null, '', window.location.pathname);
          return urlToken;
        }

        return localStorage.getItem('monitor_kiosk_token');
      }

      var token = captureToken();

      function showConnectionBanner(show) {
        document.getElementById('monitor-connection-banner').style.display = show ? 'block' : 'none';
      }

      function applyActiveTab() {
        document.querySelectorAll('.monitor-tab-btn').forEach(function (btn) {
          btn.classList.toggle('active', btn.dataset.target === activeTarget);
        });
        document.querySelectorAll('.monitor-pane').forEach(function (pane) {
          pane.classList.toggle('active', pane.id === activeTarget);
        });
      }

      document.querySelectorAll('.monitor-tab-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          activeTarget = btn.dataset.target;
          applyActiveTab();
        });
      });

      function poll() {
        if (!token) {
          showConnectionBanner(true);
            document.getElementById('monitor-board-content').innerHTML =
              '<div class="monitor-empty">No kiosk token found. Scan this device\'s QR code again.</div>';
          return;
        }

        var dateParam = monitorGregorianStringFromDate(currentMonitorDate);

        fetch('/monitor-kiosk/board?date=' + encodeURIComponent(dateParam), { headers: { 'X-Kiosk-Token': token } })
          .then(function (res) {
            if (res.status === 401) {
              showConnectionBanner(true);
              throw new Error('unauthorized');
            }
            showConnectionBanner(false);
            return res.text();
          })
          .then(function (html) {
            document.getElementById('monitor-board-content').innerHTML = html;
            applyActiveTab();
            applySectionTabs();
          })
          .catch(function () {
            // Connection banner already shown for 401s; network errors just
            // leave the last-known board content on screen until the next poll.
          });
      }

      poll();
      pollTimer = setInterval(poll, POLL_INTERVAL_MS);
    })();
  </script>
</body>
</html>
