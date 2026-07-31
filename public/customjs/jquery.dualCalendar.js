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
    'gregorian': ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"],
    'ethiopian': ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"],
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
        onSelect: null
      }, options);

      const isRange = settings.mode === 'range';

      let $picker = $input.data('ethioPickerUI');
      if (!$picker) {
        const width = isRange ? '580px' : '300px';
        $picker = $(`
          <div class="ethio-picker-popup" style="display:none; position:absolute; z-index:99999; background:#ffffff; border:1px solid #cbd5e1; box-shadow:0 10px 25px -5px rgba(0,0,0,0.15); border-radius:8px; padding:12px; font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif; width:${width}; box-sizing:border-box;">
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
      }

      function getTodayJD() {
        const now = new Date();
        return EthCalendar.gregorianToJD(now.getFullYear(), now.getMonth() + 1, now.getDate());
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
        // else → leave startJD & endJD as null (no selection)

        if (startJD !== null && endJD !== null && startJD > endJD) {
            const t = startJD; startJD = endJD; endJD = t;
        }

        $input.data('startJD', startJD);
        $input.data('endJD', endJD);
        $input.data('selecting', 'start');

        // Always show current month even when nothing is selected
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

        // Start year/month (used to disable earlier options while choosing end date)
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

        // Month options – show but disable months before start
        const monthOpts = monthList.map((name, idx) => {
          const monthNum = idx + 1;
          let disabled = '';
          if (startY !== null) {
            if (y < startY || (y === startY && monthNum < startM)) {
              disabled = ' disabled';
            }
          }
          return `<option value="${monthNum}" ${m === monthNum ? 'selected' : ''}${disabled}>${name}</option>`;
        }).join('');

        // Year options – show but disable years before start
        const startYr = Math.min(settings.minYear, y - 15);
        const endYr   = Math.max(settings.maxYear, y + 15);
        let yearOpts = '';
        for (let yr = startYr; yr <= endYr; yr++) {
          const disabled = (startY !== null && yr < startY) ? ' disabled' : '';
          yearOpts += `<option value="${yr}" ${y === yr ? 'selected' : ''}${disabled}>${yr}</option>`;
        }

        const firstDayJD = (currentCal === 'gregorian')
          ? EthCalendar.gregorianToJD(y, m, 1)
          : EthCalendar.ethiopianToJD(y, m, 1);
        const startDayOfWeek = (firstDayJD + 1) % 7;
        const totalDays = EthCalendar.getDaysInMonth(currentCal, y, m);

        // Weekday headers – fixed width for alignment
        const headers = WEEKDAYS[currentCal].map(w =>
          `<th style="padding:3px; font-size:11px; color:#64748b; width:28px; text-align:center;">${w}</th>`
        ).join('');

        let daysHtml = '';
        let cellCount = 0;

        for (let i = 0; i < startDayOfWeek; i++) {
          daysHtml += '<td></td>';
          cellCount++;
        }

        for (let dayNum = 1; dayNum <= totalDays; dayNum++) {
          if (cellCount % 7 === 0 && cellCount > 0) daysHtml += '</tr><tr>';

          const thisJD = (currentCal === 'gregorian')
            ? EthCalendar.gregorianToJD(y, m, dayNum)
            : EthCalendar.ethiopianToJD(y, m, dayNum);

          const isStart   = (startJD !== null && thisJD === startJD);
          const isEnd     = (endJD   !== null && thisJD === endJD);
          const inRange   = isRange && startJD !== null && endJD !== null && thisJD > startJD && thisJD < endJD;
          const isDisabled = isRange && selecting === 'end' && startJD !== null && thisJD < startJD;

          let style = 'cursor:pointer; border-radius:50%; width:26px; height:26px; line-height:26px; display:inline-block; text-align:center; color:#1e293b;';
          let extraClass = '';

          if (isDisabled) {
            style = 'border-radius:50%; width:26px; height:26px; line-height:26px; display:inline-block; text-align:center; color:#cbd5e1; cursor:not-allowed;';
            extraClass = ' ethio-disabled';
          } else if (isStart || isEnd) {
            style = 'background:#7367f0; color:#ffffff; font-weight:bold; border-radius:50%; width:26px; height:26px; line-height:26px; display:inline-block; text-align:center;';
          } else if (inRange) {
            style = 'background:#e9e7fd; color:#5e50ee; border-radius:0; width:100%; height:26px; line-height:26px; display:inline-block; text-align:center;';
          }

          daysHtml += `<td style="text-align:center; padding:1px; width:28px;">
            <span class="ethio-day-cell${extraClass}" data-day="${dayNum}" data-jd="${thisJD}" data-side="${side}" style="${style}">${dayNum}</span>
          </td>`;
          cellCount++;
        }

        return `
          <div class="ethio-month-panel" data-side="${side}" style="flex:1; min-width:0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; gap:4px;">
              <select class="ethio-month-select" data-side="${side}"
                style="font-size:12px; padding:3px; border:1px solid #cbd5e1; border-radius:4px; width:55%; cursor:pointer;">
                ${monthOpts}
              </select>
              <select class="ethio-year-select" data-side="${side}"
                style="font-size:12px; padding:3px; border:1px solid #cbd5e1; border-radius:4px; width:42%; cursor:pointer;">
                ${yearOpts}
              </select>
            </div>
            <table style="width:100%; border-collapse:collapse;">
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

        let bodyHtml = '';
        if (isRange) {
          let viewJD2 = $input.data('viewJD2') || EthCalendar.addMonths(viewJD, currentCal, 1);
          $input.data('viewJD2', viewJD2);
          bodyHtml = `
            <div style="display:flex; gap:12px;">
              ${buildMonthHtml(viewJD, 'left')}
              <div style="width:1px; background:#e2e8f0;"></div>
              ${buildMonthHtml(viewJD2, 'right')}
            </div>
          `;
        } else {
          bodyHtml = buildMonthHtml(viewJD, 'left');
        }

        let ethRange = '—', gregRange = '—';
        if (startJD !== null && endJD !== null) {
          const ethCal = (currentCal === 'ethiopian') ? 'ethiopian' : 'ethiopian-am';
          if (isRange && startJD !== endJD) {
            ethRange  = `${formatDisplay(startJD, ethCal)} → ${formatDisplay(endJD, ethCal)}`;
            gregRange = `${formatDisplay(startJD, 'gregorian')} → ${formatDisplay(endJD, 'gregorian')}`;
          } else {
            ethRange  = formatDisplay(startJD, ethCal);
            gregRange = formatDisplay(startJD, 'gregorian');
          }
        }

        const todayLabel = (currentCal === 'ethiopian-am') ? 'ዛሬ' : 'Today';
        const applyLabel = (currentCal === 'ethiopian-am') ? 'Apply' : 'Apply';

        // Today button only in single mode
        const todayBtnHtml = isRange ? '' : `
          <button type="button" class="ethio-today-btn" style="background:#f1f5f9; border:1px solid #cbd5e1; border-radius:4px; padding:5px 12px; font-size:12px; cursor:pointer; color:#1e293b;">
            ${todayLabel}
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

        // Range mode: both dates required
        if (isRange) {
          if (startJD === null || endJD === null || startJD === endJD) {
                toastrMessage('error',"Please select both a start date and an end date.","Error");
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
        $picker.hide();
      }

      // ===== Events =====
      $input.off('.ethioPicker').on('click.ethioPicker focus.ethioPicker', function (e) {
        e.stopPropagation();
        resetFromInput();
        const offset = $input.offset();
        $('.ethio-picker-popup').hide();
        $picker.css({
          top: offset.top + $input.outerHeight() + 6,
          left: offset.left
        }).show();
        renderGrid();
      });

      // Close button (outside click does NOT close)
      $picker.off('click.ethioClose').on('click.ethioClose', '.ethio-close-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $picker.hide();
      });

      // Calendar mode
      $picker.off('change.ethioMode').on('change.ethioMode', '.ethio-cal-mode', function () {
        $input.data('currentCal', $(this).val());
        const viewJD = $input.data('viewJD') || getTodayJD();
        $input.data('viewJD2', EthCalendar.addMonths(viewJD, $(this).val(), 1));
        renderGrid();
      });

      // Month / Year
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

      // Day click
      $picker.off('click.ethioDay').on('click.ethioDay', '.ethio-day-cell', function (e) {
        e.preventDefault();
        e.stopPropagation();

        // ignore disabled days
        if ($(this).hasClass('ethio-disabled')) return;

        const thisJD = parseInt($(this).data('jd'), 10);
        if (!thisJD) return;

        if (!isRange) {
          $input.data('startJD', thisJD);
          $input.data('endJD', thisJD);
          renderGrid();
          return;
        }

        // Range mode
        let selecting = $input.data('selecting');
        let startJD = $input.data('startJD');
        let endJD   = $input.data('endJD');

        if (selecting === 'start' || startJD === null) {
          // first click → set start
          startJD = thisJD;
          endJD   = null;                 // clear previous end
          $input.data('selecting', 'end');
        } else {
          // second click → set end (only allowed if >= start)
          if (thisJD < startJD) return;   // safety check
          endJD = thisJD;
          $input.data('selecting', 'start');
        }

        $input.data('startJD', startJD);
        $input.data('endJD', endJD);
        renderGrid();
      });

      // Today (single mode only)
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

      // Apply
      $picker.off('click.ethioApply').on('click.ethioApply', '.ethio-apply-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        applySelection();
      });
    });
  };
})(jQuery);