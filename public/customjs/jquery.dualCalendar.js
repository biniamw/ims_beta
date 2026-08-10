(function ($) {
  const EthCalendar = {
    gregorianToJD: function (year, month, day) {
      const a = Math.floor((14 - month) / 12);
      const y = year + 4800 - a;
      const m = month + 12 * a - 3;
      return day + Math.floor((153 * m + 2) / 5) + 365 * y + Math.floor(y / 4) - Math.floor(y / 100) + Math.floor(y / 400) - 32045;
    },
    jdToGregorian: function (jd) {
      const l = jd + 68569;
      const n = Math.floor((4 * l) / 146097);
      const l1 = l - Math.floor((146097 * n + 3) / 4);
      const i = Math.floor((4000 * (l1 + 1)) / 1461001);
      const l2 = l1 - Math.floor((1461 * i) / 4) + 31;
      const j = Math.floor((80 * l2) / 2447);
      const day = l2 - Math.floor((2447 * j) / 80);
      const l3 = Math.floor(j / 11);
      const month = j + 2 - 12 * l3;
      const year = 100 * (n - 49) + i + l3;
      return { year, month, day };
    },
    ethiopianToJD: function (year, month, day) {
      const ERA = 1723856;
      return (ERA + 365) + 365 * (year - 1) + Math.floor(year / 4) + 30 * (month - 1) + day - 1;
    },
    jdToEthiopian: function (jd) {
      const ERA = 1723856;
      const r = ((jd - ERA) % 1461 + 1461) % 1461;
      const n = (r % 365) + 365 * Math.floor(r / 1460);
      const year = 4 * Math.floor((jd - ERA) / 1461) + Math.floor(r / 365) - Math.floor(r / 1460);
      const month = Math.floor(n / 30) + 1;
      const day = (n % 30) + 1;
      return { year, month, day };
    },
    isEthiopianLeapYear: function (year) {
      return (year + 1) % 4 === 0;
    },
    getDaysInMonth: function (calSystem, year, month) {
      if (calSystem === 'gregorian') {
        return new Date(year, month, 0).getDate();
      } else {
        if (month <= 12) return 30;
        return this.isEthiopianLeapYear(year) ? 6 : 5;
      }
    },
    addMonths: function (jd, cal, delta) {
      let y, m, d;
      if (cal === 'gregorian') {
        const g = this.jdToGregorian(jd);
        y = g.year; m = g.month; d = g.day;
        m += delta;
        while (m > 12) { m -= 12; y++; }
        while (m < 1)  { m += 12; y--; }
        d = Math.min(d, this.getDaysInMonth('gregorian', y, m));
        return this.gregorianToJD(y, m, d);
      } else {
        const e = this.jdToEthiopian(jd);
        y = e.year; m = e.month; d = e.day;
        m += delta;
        while (m > 13) { m -= 13; y++; }
        while (m < 1)  { m += 13; y--; }
        d = Math.min(d, this.getDaysInMonth(cal, y, m));
        return this.ethiopianToJD(y, m, d);
      }
    }
  };

  const MONTHS = {
    'gregorian': ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
    'ethiopian': ["Meskerem", "Tikimt", "Hidar", "Tahsas", "Tir", "Yekatit", "Megabit", "Miyazya", "Ginbot", "Sene", "Hamle", "Nehase", "Pagume"],
    'ethiopian-am': ["መስከረም", "ጥቅምት", "ኅዳር", "ታኅሣሥ", "ጥር", "የካቲት", "መጋቢት", "ሚያዝያ", "ግንቦት", "ሰኔ", "ሐምሌ", "ነሐሴ", "ጳጉሜ"]
  };
  const WEEKDAYS = {
    'gregorian': ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
    'ethiopian': ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
    'ethiopian-am': ["እ", "ሰ", "ማ", "ረ", "ሐ", "ዓ", "ቅ"]
  };

  $.fn.dualDatePicker = function (options) {
    return this.each(function () {
      const $input = $(this);

      const dataMode     = $input.data('ethio-mode') || $input.attr('data-ethio-mode');
      const dataCalendar = $input.data('ethio-calendar') || $input.attr('data-ethio-calendar');

      const settings = $.extend({
        calendar: dataCalendar || 'ethiopian-am',
        mode: dataMode || 'single',
        minYear: 1900,
        maxYear: 2100,
        minDate: null,
        maxDate: null,
        onSelect: null,
        onClear: null
      }, options);

      const isRange = settings.mode === 'range';
      // Always apply latest calendar (fixes re-init)
      $input.data('currentCal', settings.calendar);

      // Parse min/max in the calendar they were written in → absolute JD
      (function initMinMaxJD() {
        const system = (settings.calendar === 'gregorian') ? 'gregorian' : 'ethiopian';
        function toJD(str) {
          if (!str || !/^\d{4}-\d{1,2}-\d{1,2}$/.test($.trim(String(str)))) return null;
          const p = $.trim(String(str)).split('-').map(Number);
          return system === 'gregorian'
            ? EthCalendar.gregorianToJD(p[0], p[1], p[2])
            : EthCalendar.ethiopianToJD(p[0], p[1], p[2]);
        }
        $input.data('limitMinJD', toJD(settings.minDate));
        $input.data('limitMaxJD', toJD(settings.maxDate));
      })();

      let $picker = $input.data('ethioPickerUI');
      if (!$picker) {
        if (!$('.ethio-picker-overlay').length) {
          $('<div class="ethio-picker-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.35); z-index:99998;"></div>')
            .appendTo('body');
        }
        const width = isRange ? '580px' : '300px';
        $picker = $(`
          <div class="ethio-picker-popup" style="display:none; position:absolute; z-index:99999; background:#ffffff; border:1px solid #cbd5e1; box-shadow:0 10px 25px -5px rgba(0,0,0,0.15); border-radius:8px; padding:12px; font-family:'Montserrat', Helvetica, Arial, serif; width:${width}; box-sizing:border-box;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
              <select class="ethio-cal-mode select2" style="flex:1; padding:6px; font-size:12px; border:1px solid #cbd5e1; border-radius:4px; background:#f8fafc; font-weight:bold; cursor:pointer; margin-right:8px;">
                <option value="gregorian">Gregorian</option>
                <option value="ethiopian-am">Ethiopian</option>
              </select>
              <button type="button" class="ethio-close-btn" title="Close" style="background:transparent; border:none; width:28px; height:28px; font-size:20px; line-height:1; cursor:pointer; color:#ea5455; padding:0;"><i class="fas fa-times"></i></button>
            </div>
            <div class="ethio-picker-body"></div>
          </div>
        `).appendTo('body');
        $input.data('ethioPickerUI', $picker);
        $input.data('currentCal', settings.calendar);
        $input.data('startJD', null);
        $input.data('endJD', null);
        $input.data('selecting', 'start');
        $input.data('viewJD', null);
        $input.data('viewJD2', null);
        $input.data('hoverJD', null);
      } else {
        $picker.find('.ethio-cal-mode').val(settings.calendar);
      }

      // ========== PUT FUNCTION HERE ==========
      function applyCalendarLock() {
        const $mode = $picker.find('.ethio-cal-mode');
        $mode.val($input.data('currentCal') || settings.calendar);
        if (settings.lockCalendar) {
          $mode.prop('disabled', true)
            .css({ cursor: 'not-allowed', opacity: '0.7', background: '#f1f5f9' });
        } else {
          $mode.prop('disabled', false)
            .css({ cursor: 'pointer', opacity: '1', background: '#f8fafc' });
        }
      }

      applyCalendarLock(); // call once after picker exists
      // ======================================

      $(window).off('scroll.ethioPicker').on('scroll.ethioPicker', function () {
        if ($picker.is(':visible') && window.innerWidth < 640) {
          $input.trigger('click.ethioPicker');
        }
      });

      function closePicker() {
        $input.data('hoverJD', null);
        $picker.hide();
        $('.ethio-picker-overlay').hide();
      }

      function getTodayJD() {
        const now = new Date();
        return EthCalendar.gregorianToJD(now.getFullYear(), now.getMonth() + 1, now.getDate());
      }

      function parseLimitJD(dateStr, cal) {
        if (!dateStr || !/^\d{4}-\d{1,2}-\d{1,2}$/.test($.trim(String(dateStr)))) return null;
        const p = $.trim(String(dateStr)).split('-').map(Number);
        if (cal === 'gregorian') {
          return EthCalendar.gregorianToJD(p[0], p[1], p[2]);
        }
        return EthCalendar.ethiopianToJD(p[0], p[1], p[2]);
      }

      function getMinMaxJD() {
        return {
          minJD: $input.data('limitMinJD') != null ? $input.data('limitMinJD') : null,
          maxJD: $input.data('limitMaxJD') != null ? $input.data('limitMaxJD') : null
        };
      }

      function resetFromInput() {
        const currentCal = $input.data('currentCal');
        const val = $.trim($input.val());
        const rangeRegex = /^(\d{4}-\d{1,2}-\d{1,2})\s*(?:-|to)\s*(\d{4}-\d{1,2}-\d{1,2})$/i;
        const singleRegex = /^(\d{4}-\d{1,2}-\d{1,2})$/;

        let startJD = null, endJD = null;

        if (isRange && rangeRegex.test(val)) {
          const m = val.match(rangeRegex);
          const p1 = m[1].split('-').map(Number);
          const p2 = m[2].split('-').map(Number);
          if (currentCal === 'gregorian') {
            startJD = EthCalendar.gregorianToJD(p1[0], p1[1], p1[2]);
            endJD   = EthCalendar.gregorianToJD(p2[0], p2[1], p2[2]);
          } else {
            startJD = EthCalendar.ethiopianToJD(p1[0], p1[1], p1[2]);
            endJD   = EthCalendar.ethiopianToJD(p2[0], p2[1], p2[2]);
          }
        } else if (singleRegex.test(val)) {
          const p = val.split('-').map(Number);
          if (currentCal === 'gregorian') {
            startJD = endJD = EthCalendar.gregorianToJD(p[0], p[1], p[2]);
          } else {
            startJD = endJD = EthCalendar.ethiopianToJD(p[0], p[1], p[2]);
          }
        }

        if (startJD !== null && endJD !== null && startJD > endJD) {
          const t = startJD; startJD = endJD; endJD = t;
        }

        $input.data('startJD', startJD);
        $input.data('endJD', endJD);
        $input.data('selecting', 'start');
        $input.data('hoverJD', null);

        const todayJD = getTodayJD();
        $input.data('viewJD', startJD !== null ? startJD : todayJD);
        $input.data('viewJD2', EthCalendar.addMonths(
          startJD !== null ? startJD : todayJD,
          currentCal,
          1
        ));
      }

      function formatDate(jd, cal) {
        if (cal === 'gregorian') {
          const g = EthCalendar.jdToGregorian(jd);
          return `${g.year}-${String(g.month).padStart(2,'0')}-${String(g.day).padStart(2,'0')}`;
        } else {
          const e = EthCalendar.jdToEthiopian(jd);
          return `${e.year}-${String(e.month).padStart(2,'0')}-${String(e.day).padStart(2,'0')}`;
        }
      }

      function formatDisplay(jd, cal) {
        if (cal === 'gregorian') {
          const g = EthCalendar.jdToGregorian(jd);
          return `${MONTHS.gregorian[g.month-1]} ${g.day}, ${g.year}`;
        } else if (cal === 'ethiopian') {
          const e = EthCalendar.jdToEthiopian(jd);
          return `${MONTHS.ethiopian[e.month-1]} ${e.day}, ${e.year}`;
        } else {
          const e = EthCalendar.jdToEthiopian(jd);
          return `${MONTHS['ethiopian-am'][e.month-1]} ${e.day}, ${e.year}`;
        }
      }

      function buildMonthHtml(viewJD, side) {
        const currentCal = $input.data('currentCal');
        const startJD    = $input.data('startJD');
        const endJD      = $input.data('endJD');
        const selecting  = $input.data('selecting');

        let y, m;
        if (currentCal === 'gregorian') {
          const g = EthCalendar.jdToGregorian(viewJD);
          y = g.year; m = g.month;
        } else {
          const e = EthCalendar.jdToEthiopian(viewJD);
          y = e.year; m = e.month;
        }

        let startY = null, startM = null;
        if (isRange && selecting === 'end' && startJD !== null) {
          if (currentCal === 'gregorian') {
            const g = EthCalendar.jdToGregorian(startJD);
            startY = g.year;
            startM = g.month;
          } else {
            const e = EthCalendar.jdToEthiopian(startJD);
            startY = e.year;
            startM = e.month;
          }
        }

        const monthList = MONTHS[currentCal];

        const { minJD, maxJD } = getMinMaxJD();

        // Month options – disable months outside min/max
        const monthOpts = monthList.map((name, idx) => {
          const monthNum = idx + 1;
          let disabled = '';

          // existing: before start while choosing end
          if (startY !== null) {
            if (y < startY || (y === startY && monthNum < startM)) {
              disabled = ' disabled';
            }
          }

          // minDate / maxDate
          if (minJD !== null) {
            const monthStartJD = (currentCal === 'gregorian')
              ? EthCalendar.gregorianToJD(y, monthNum, 1)
              : EthCalendar.ethiopianToJD(y, monthNum, 1);
            const daysInM = EthCalendar.getDaysInMonth(currentCal, y, monthNum);
            const monthEndJD = (currentCal === 'gregorian')
              ? EthCalendar.gregorianToJD(y, monthNum, daysInM)
              : EthCalendar.ethiopianToJD(y, monthNum, daysInM);
            if (monthEndJD < minJD) disabled = ' disabled';
          }
          if (maxJD !== null) {
            const monthStartJD = (currentCal === 'gregorian')
              ? EthCalendar.gregorianToJD(y, monthNum, 1)
              : EthCalendar.ethiopianToJD(y, monthNum, 1);
            if (monthStartJD > maxJD) disabled = ' disabled';
          }

          return `<option value="${monthNum}" ${m === monthNum ? 'selected' : ''}${disabled}>${name}</option>`;
        }).join('');

        // Year options – show but disable years outside min/max
        const startYr = Math.min(settings.minYear, y - 15);
        const endYr   = Math.max(settings.maxYear, y + 15);
        let yearOpts = '';
        for (let yr = startYr; yr <= endYr; yr++) {
          let disabled = '';
          if (startY !== null && yr < startY) disabled = ' disabled';
          if (minJD !== null) {
            const yearEndJD = (currentCal === 'gregorian')
              ? EthCalendar.gregorianToJD(yr, 12, 31)
              : EthCalendar.ethiopianToJD(yr, 13, EthCalendar.getDaysInMonth(currentCal, yr, 13));
            if (yearEndJD < minJD) disabled = ' disabled';
          }
          if (maxJD !== null) {
            const yearStartJD = (currentCal === 'gregorian')
              ? EthCalendar.gregorianToJD(yr, 1, 1)
              : EthCalendar.ethiopianToJD(yr, 1, 1);
            if (yearStartJD > maxJD) disabled = ' disabled';
          }
          yearOpts += `<option value="${yr}" ${y === yr ? 'selected' : ''}${disabled}>${yr}</option>`;
        }

        const firstDayJD = (currentCal === 'gregorian')
          ? EthCalendar.gregorianToJD(y, m, 1)
          : EthCalendar.ethiopianToJD(y, m, 1);
        const startDayOfWeek = (firstDayJD + 1) % 7;
        const totalDays = EthCalendar.getDaysInMonth(currentCal, y, m);

        const headers = WEEKDAYS[currentCal].map(w =>
          `<th style="padding:3px; font-size:12.6px; color:#0000008A; width:39px; text-align:center; font-family:'Montserrat', Helvetica, Arial, serif;">${w}</th>`
        ).join('');

        let daysHtml = '';
        let cellCount = 0;

        for (let i = 0; i < startDayOfWeek; i++) {
          daysHtml += '<td></td>';
          cellCount++;
        }

        
        for (let dayNum = 1; dayNum <= totalDays; dayNum++) {
          if (cellCount % 7 === 0 && cellCount > 0) {
            daysHtml += '</tr><tr style="height:0.05rem;"><td colspan="7"></td></tr><tr>';
          }

          const thisJD = (currentCal === 'gregorian')
            ? EthCalendar.gregorianToJD(y, m, dayNum)
            : EthCalendar.ethiopianToJD(y, m, dayNum);

          const hoverJD = $input.data('hoverJD');
          const displayEndJD = (endJD !== null) ? endJD : hoverJD;

          const isStart = (startJD !== null && thisJD === startJD);
          const isEnd   = (displayEndJD !== null && thisJD === displayEndJD);
          const inRange = isRange && startJD !== null && displayEndJD !== null &&
                          thisJD > startJD && thisJD < displayEndJD;
          const outOfLimit = (minJD !== null && thisJD < minJD) ||
                             (maxJD !== null && thisJD > maxJD);
          const isDisabled = outOfLimit ||
            (isRange && $input.data('selecting') === 'end' &&
             startJD !== null && thisJD < startJD);
          const onlyStart = isStart && displayEndJD === null;

          let tdStyle = 'text-align:center; padding:0; width:39px; height:39px; vertical-align:middle;';
          let spanStyle = "cursor:pointer; width:39px; height:39px; line-height:39px; display:inline-block; text-align:center; color:#1e293b; border-radius:50%; position:relative; z-index:1; font-family:'Montserrat', Helvetica, Arial, serif;";
          let extraClass = ' ethio-day-cell';

          if (isDisabled) {
            spanStyle += ' color:#cbd5e1; cursor:not-allowed;';
            extraClass += ' ethio-disabled';
          } else if (!isRange && (isStart || isEnd)) {
            tdStyle  += ' background:#7367f0; border-radius:50px;';
            spanStyle += ' background:#7367f0; color:#fff; border-radius:50px;';
            extraClass += ' ethio-selected';
          } else if (onlyStart || (isStart && !isEnd)) {
            tdStyle  += ' background:#7367f0; border-radius:50px 0 0 50px;';
            spanStyle += ' background:#7367f0; color:#fff; border-radius:50px 0 0 50px;';
            extraClass += ' ethio-selected';
          } else if (isEnd && !isStart) {
            tdStyle  += ' background:#7367f0; border-radius:0 50px 50px 0;';
            spanStyle += ' background:#7367f0; color:#fff; border-radius:0 50px 50px 0;';
            extraClass += ' ethio-selected';
          } else if (isStart && isEnd) {
            tdStyle  += ' background:#7367f0; border-radius:50px;';
            spanStyle += ' background:#7367f0; color:#fff; border-radius:50px;';
            extraClass += ' ethio-selected';
          } else if (inRange) {
            tdStyle  += ' background:#f3f2fe;';
            spanStyle += ' color:#6e6b7b; border-radius:0; width:100%; background:transparent;';
            extraClass += ' ethio-in-range';
          }

          daysHtml += `<td style="${tdStyle}">
            <span class="${extraClass.trim()}" data-day="${dayNum}" data-jd="${thisJD}" data-side="${side}" style="${spanStyle}">${dayNum}</span>
          </td>`;
          cellCount++;
        }

        return `
          <div class="ethio-month-panel" data-side="${side}" style="flex:0 0 auto; width:295px; min-width:295px;">
            <div style="display:flex; align-items:center; gap:4px; margin-bottom:6px;">
              <button type="button" class="ethio-nav-btn" data-nav="month-prev" data-side="${side}"
                style="border:none; background:transparent; cursor:pointer; font-size:18px; line-height:1; color:#6e6b7b; padding:0 4px; height:28px; display:flex; align-items:center;">
                <i class="fas fa-angle-left"></i>
              </button>

              <select class="ethio-month-select" data-side="${side}"
                style="font-size:12px; padding:3px 4px; border:1px solid #cbd5e1; border-radius:4px; flex:1; cursor:pointer; height:28px; font-family:'Montserrat', Helvetica, Arial, serif;">
                ${monthOpts}
              </select>

              <select class="ethio-year-select" data-side="${side}"
                style="font-size:12px; padding:3px 4px; border:1px solid #cbd5e1; border-radius:4px; flex:1; cursor:pointer; height:28px; font-family:'Montserrat', Helvetica, Arial, serif;">
                ${yearOpts}
              </select>

              <button type="button" class="ethio-nav-btn" data-nav="month-next" data-side="${side}"
                style="border:none; background:transparent; cursor:pointer; font-size:18px; line-height:1; color:#6e6b7b; padding:0 4px; height:28px; display:flex; align-items:center;">
                <i class="fas fa-angle-right"></i>
              </button>
            </div>
            <table style="width:295px; min-width:295px; border-collapse:collapse; table-layout:fixed;">
              <thead><tr>${headers}</tr></thead>
              <tbody><tr>${daysHtml}</tr></tbody>
            </table>
          </div>
        `;
      }

      function renderGrid() {
        let viewJD = $input.data('viewJD');
        if (!viewJD) {
          resetFromInput();
          viewJD = $input.data('viewJD');
        }
        const currentCal = $input.data('currentCal');
        const startJD = $input.data('startJD');
        const endJD   = $input.data('endJD');

        const isMobile = window.innerWidth < 767;
        const useDual  = isRange && !isMobile;

        let bodyHtml = '';
        if (useDual) {
          let viewJD2 = $input.data('viewJD2') || EthCalendar.addMonths(viewJD, currentCal, 1);
          $input.data('viewJD2', viewJD2);
          bodyHtml = `
            <div style="display:flex; gap:12px; flex-direction:row;">
              ${buildMonthHtml(viewJD, 'left')}
              <div style="width:1px; background:#e2e8f0; flex-shrink:0;"></div>
              ${buildMonthHtml(viewJD2, 'right')}
            </div>
          `;
          $picker.css({ width: '640px', maxWidth: 'calc(100vw - 16px)' });
        } else {
          bodyHtml = buildMonthHtml(viewJD, 'left');
          $picker.css({ width: '320px', maxWidth: 'calc(100vw - 16px)' });
        }

        const popupW = useDual ? 580 : 300;
        const left = Math.min($input.offset().left, window.innerWidth - popupW - 8);
        $picker.css('left', Math.max(8, left));

        let ethRange = '—', gregRange = '—';
        const ethCal = (currentCal === 'ethiopian') ? 'ethiopian' : 'ethiopian-am';

        if (isRange && startJD !== null && endJD !== null) {
          ethRange  = `${formatDisplay(startJD, ethCal)} → ${formatDisplay(endJD, ethCal)}`;
          gregRange = `${formatDisplay(startJD, 'gregorian')} → ${formatDisplay(endJD, 'gregorian')}`;
        } else if (startJD !== null) {
          ethRange  = formatDisplay(startJD, ethCal);
          gregRange = formatDisplay(startJD, 'gregorian');
        }

        const clearLabel  = 'Clear';
        const todayLabel  = 'Today';
        const applyLabel  = 'Apply';

        const todayBtnHtml = isRange ? '' : `
          <button type="button" class="ethio-today-btn" style="background:#f1f5f9; border:1px solid #cbd5e1; border-radius:4px; padding:5px 12px; font-size:12px; cursor:pointer; color:#1e293b;">
            ${todayLabel}
          </button>
        `;

        const clearBtnHtml = `
          <button type="button" class="ethio-clear-btn"
            style="background:#f1f5f9; border:1px solid #cbd5e1; border-radius:4px; padding:5px 12px; font-size:12px; cursor:pointer; color:#1e293b;">
            ${clearLabel}
          </button>
        `;

        const html = `
          ${bodyHtml}
          <div style="margin-top:10px; border-top:1px solid #e2e8f0; padding-top:8px;">
            <div style="display:flex; justify-content:space-between; font-size:11px; color:#475569; line-height:1.45;">
              <div style="max-width:48%;"><strong>Ethiopian:</strong><br>${ethRange}</div>
              <div style="max-width:48%; text-align:right;"><strong>Gregorian:</strong><br>${gregRange}</div>
            </div>
            <div style="text-align:center; margin-top:10px; display:flex; gap:8px; justify-content:center;">
              ${clearBtnHtml}
              ${todayBtnHtml}
              <button type="button" class="ethio-apply-btn" style="background:#7367f0; border:1px solid #1d4ed8; border-radius:4px; padding:5px 16px; font-size:12px; cursor:pointer; color:#ffffff; font-weight:600;">
                ${applyLabel}
              </button>
            </div>
          </div>
        `;
        $picker.find('.ethio-picker-body').html(html);
        $picker.find('.ethio-cal-mode').val(currentCal);
      }

      function applySelection() {
        const startJD = $input.data('startJD');
        const endJD   = $input.data('endJD');

        if (isRange) {
          if (startJD === null || endJD === null) {
            toastrMessage('error', "Please select both a start date and an end date.", "Error");
            return;
          }
        } else {
          if (startJD === null) return;
        }

        const currentCal = $input.data('currentCal');
        let value;
        if (isRange) {
          value = `${formatDate(startJD, currentCal)} to ${formatDate(endJD, currentCal)}`;
        } else {
          value = formatDate(startJD, currentCal);
        }

        $input.val(value).trigger('change');
        if (typeof settings.onSelect === 'function') {
          settings.onSelect.call($input, value, currentCal, startJD, endJD);
        }
        closePicker();
      }

      // ===== Events =====
      $input.off('.ethioPicker').on('click.ethioPicker focus.ethioPicker', function (e) {
        e.stopPropagation();

        $input.data('currentCal', settings.calendar);

        resetFromInput();
        $('.ethio-picker-popup').hide();

        const isMobile = window.innerWidth < 640;
        const rect = $input[0].getBoundingClientRect();
        const gap = 2;

        $picker.css({ visibility: 'hidden', display: 'block', position: isMobile ? 'fixed' : 'absolute' });
        renderGrid();

        const pickerH = $picker.outerHeight();
        const pickerW = $picker.outerWidth();
        const viewportH = window.innerHeight;
        const viewportW = window.innerWidth;

        let top, left;

        if (isMobile) {
          top = rect.bottom + gap;
          if (top + pickerH > viewportH - 8) {
            top = Math.max(8, rect.top - pickerH - gap);
          }
          left = rect.left;
          if (left + pickerW > viewportW - 8) {
            left = viewportW - pickerW - 8;
          }
          if (left < 8) left = 8;

          $picker.css({
            position: 'fixed',
            top: top + 'px',
            left: left + 'px',
            right: 'auto',
            bottom: 'auto',
            visibility: 'visible',
            display: 'block',
            maxWidth: 'calc(100vw - 16px)',
            zIndex: 99999
          });
        } else {
          const scrollX = window.pageXOffset || document.documentElement.scrollLeft;
          const scrollY = window.pageYOffset || document.documentElement.scrollTop;

          top = rect.bottom + scrollY + gap;
          left = rect.left + scrollX;

          if (rect.bottom + gap + pickerH > viewportH && rect.top > pickerH + gap) {
            top = rect.top + scrollY - pickerH - gap;
          }
          if (left + pickerW > scrollX + viewportW - 8) {
            left = scrollX + viewportW - pickerW - 8;
          }
          if (left < scrollX + 8) left = scrollX + 8;

          $picker.css({
            position: 'absolute',
            top: top + 'px',
            left: left + 'px',
            visibility: 'visible',
            display: 'block',
            maxWidth: 'calc(100vw - 16px)',
            zIndex: 99999
          });
        }

        $('.ethio-picker-overlay').show();
      });

      $(document).off('mousedown.ethioOverlay').on('mousedown.ethioOverlay', '.ethio-picker-overlay', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $picker.removeClass('ethio-shake');
        void $picker[0].offsetWidth;
        $picker.addClass('ethio-shake');
      });

      $picker.off('click.ethioClose').on('click.ethioClose', '.ethio-close-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        closePicker();
      });

      $picker.off('change.ethioMode').on('change.ethioMode', '.ethio-cal-mode', function () {
        if (settings.lockCalendar) {
          $(this).val($input.data('currentCal'));
          return;
        }
        $input.data('currentCal', $(this).val());
        const viewJD = $input.data('viewJD') || getTodayJD();
        $input.data('viewJD2', EthCalendar.addMonths(viewJD, $(this).val(), 1));
        renderGrid();
      });

      $picker.off('change.ethioMonth').on('change.ethioMonth', '.ethio-month-select', function () {
        const side = $(this).data('side');
        const newM = parseInt($(this).val(), 10);
        const currentCal = $input.data('currentCal');
        let key = side === 'right' ? 'viewJD2' : 'viewJD';
        let viewJD = $input.data(key);

        if (currentCal === 'gregorian') {
          const g = EthCalendar.jdToGregorian(viewJD);
          const d = Math.min(g.day, EthCalendar.getDaysInMonth('gregorian', g.year, newM));
          viewJD = EthCalendar.gregorianToJD(g.year, newM, d);
        } else {
          const e = EthCalendar.jdToEthiopian(viewJD);
          const d = Math.min(e.day, EthCalendar.getDaysInMonth(currentCal, e.year, newM));
          viewJD = EthCalendar.ethiopianToJD(e.year, newM, d);
        }
        $input.data(key, viewJD);
        renderGrid();
      });

      $picker.off('change.ethioYear').on('change.ethioYear', '.ethio-year-select', function () {
        const side = $(this).data('side');
        const newY = parseInt($(this).val(), 10);
        const currentCal = $input.data('currentCal');
        let key = side === 'right' ? 'viewJD2' : 'viewJD';
        let viewJD = $input.data(key);

        if (currentCal === 'gregorian') {
          const g = EthCalendar.jdToGregorian(viewJD);
          const d = Math.min(g.day, EthCalendar.getDaysInMonth('gregorian', newY, g.month));
          viewJD = EthCalendar.gregorianToJD(newY, g.month, d);
        } else {
          const e = EthCalendar.jdToEthiopian(viewJD);
          const d = Math.min(e.day, EthCalendar.getDaysInMonth(currentCal, newY, e.month));
          viewJD = EthCalendar.ethiopianToJD(newY, e.month, d);
        }
        $input.data(key, viewJD);
        renderGrid();
      });

      $picker.off('mousedown.ethioDay click.ethioDay pointerdown.ethioDay')
        .on('pointerdown.ethioDay', '.ethio-day-cell', function (e) {
        e.preventDefault();
        e.stopPropagation();

        if ($(this).hasClass('ethio-disabled')) return;

        const thisJD = parseInt($(this).data('jd'), 10);
        if (!thisJD) return;

        const limits = getMinMaxJD();
        if ((limits.minJD !== null && thisJD < limits.minJD) ||
            (limits.maxJD !== null && thisJD > limits.maxJD)) return;

        $input.data('hoverJD', null);

        if (!isRange) {
          $input.data('startJD', thisJD);
          $input.data('endJD', thisJD);
          renderGrid();
          return;
        }

        let selecting = $input.data('selecting');
        let startJD  = $input.data('startJD');
        let endJD    = $input.data('endJD');

        if (startJD !== null && endJD !== null && startJD !== endJD) {
          if (thisJD >= startJD) {
            endJD = thisJD;
            $input.data('selecting', 'start');
          } else {
            startJD = thisJD;
            endJD   = null;
            $input.data('selecting', 'end');
          }
        } else if (selecting === 'end' && startJD !== null) {
          if (thisJD < startJD) return;
          endJD = thisJD;
          $input.data('selecting', 'start');
        } else {
          startJD = thisJD;
          endJD   = null;
          $input.data('selecting', 'end');
        }

        $input.data('startJD', startJD);
        $input.data('endJD', endJD);
        renderGrid();
      });

      const isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
      $picker.off('mouseenter.ethioHover mouseleave.ethioHover', '.ethio-day-cell')
        .off('mouseleave.ethioBody', '.ethio-picker-body');

      if (!isTouchDevice) {
        $picker
          .on('mouseenter.ethioHover', '.ethio-day-cell:not(.ethio-disabled)', function () {
            if (!isRange) return;
            if ($input.data('selecting') !== 'end') return;
            const startJD = $input.data('startJD');
            if (startJD === null) return;
            const thisJD = parseInt($(this).data('jd'), 10);
            if (!thisJD || thisJD < startJD) return;
            if ($input.data('hoverJD') === thisJD) return;
            $input.data('hoverJD', thisJD);
            renderGrid();
          })
          .on('mouseleave.ethioBody', '.ethio-picker-body', function () {
            if ($input.data('hoverJD') !== null) {
              $input.data('hoverJD', null);
              renderGrid();
            }
          });
      }

      $picker.off('click.ethioToday').on('click.ethioToday', '.ethio-today-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const today = getTodayJD();
        $input.data('startJD', today);
        $input.data('endJD', today);
        $input.data('viewJD', today);
        $input.data('selecting', 'start');
        renderGrid();
      });

      $picker.off('click.ethioClear').on('click.ethioClear', '.ethio-clear-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const todayJD = getTodayJD();
        const currentCal = $input.data('currentCal');

        $input.data('startJD', null);
        $input.data('endJD', null);
        $input.data('hoverJD', null);
        $input.data('selecting', 'start');
        $input.data('viewJD', todayJD);
        $input.data('viewJD2', EthCalendar.addMonths(todayJD, currentCal, 1));

        // optional: clear the input
        // $input.val('').trigger('change');

        renderGrid();

        if (typeof settings.onClear === 'function') {
          settings.onClear.call($input);
        }
      });

      $picker.off('click.ethioNav').on('click.ethioNav', '.ethio-nav-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const nav  = $(this).data('nav');
        const side = $(this).data('side');
        const currentCal = $input.data('currentCal');
        const key = (side === 'right') ? 'viewJD2' : 'viewJD';
        let viewJD = $input.data(key) || getTodayJD();

        let y, m, d;
        if (currentCal === 'gregorian') {
          const g = EthCalendar.jdToGregorian(viewJD);
          y = g.year; m = g.month; d = g.day;
        } else {
          const eCal = EthCalendar.jdToEthiopian(viewJD);
          y = eCal.year; m = eCal.month; d = eCal.day;
        }

        const maxMonth = (currentCal === 'gregorian') ? 12 : 13;

        if (nav === 'month-prev') {
          m -= 1;
          if (m < 1) { m = maxMonth; y -= 1; }
        } else if (nav === 'month-next') {
          m += 1;
          if (m > maxMonth) { m = 1; y += 1; }
        }

        d = Math.min(d, EthCalendar.getDaysInMonth(currentCal, y, m));

        viewJD = (currentCal === 'gregorian')
          ? EthCalendar.gregorianToJD(y, m, d)
          : EthCalendar.ethiopianToJD(y, m, d);

        $input.data(key, viewJD);
        renderGrid();
      });

      $picker.off('click.ethioApply').on('click.ethioApply', '.ethio-apply-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        applySelection();
      });
    });
  };
})(jQuery);