
$(function () {
    cardSection = $('#page-block');
    customPageSection = $('#page-block');
});

$(window).on('load', function() {
    if (feather) {
        feather.replace({
            width: 14,
            height: 14
        });
    }
});

function changeurl(url){
    var new_url=url;
    window.history.pushState("data","Title",new_url);
    $("#main-content").load(new_url);
}

function toastrMessage($type,$message,$info){
    toastr[$type]($message,$info,{
        "closeButton": true,
        "debug": true,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-center",
        "preventDuplicates": true,
        "preventOpenDuplicates": true,
        "onclick": null,
        "showDuration": "3000",
        "hideDuration": "1000",
        "timeOut": "10000",
        "extendedTimeOut": "10000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    });
}

function blockPage(element,message) {
    element.block({
        message: 
        `<div class="d-flex justify-content-center align-items-center mr-50 mb-50">
            <div class="sk-chase sk-primary">
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
                <div class="sk-chase-dot"></div>
            </div>
        </div>${message}`,
        css: {
            backgroundColor: 'transparent',
            color: '#fff',
            border: '0'
        },
        overlayCSS: {
            opacity: 0.5
        },
    });
}

function unblockPage(element) {
    element.unblock();
}

const yearSelectPlugin = (pluginConfig) => {
    const defaultConfig = {
        yearStart: 1900,
        yearEnd: 2050
    };
    const config = { ...defaultConfig, ...pluginConfig };

    return (instance) => {
        return {
            onReady() {
                const yearInput = instance.calendarContainer.querySelector(".cur-year");
                if (!yearInput) return;

                const select = document.createElement("select");
                select.className = "flatpickr-monthDropdown-months";
                select.style.appearance = "auto";
                select.style.marginLeft = "5px";
                select.style.cursor = "pointer";

                // 1. CLAMPING: Ensure the starting year is within our dropdown bounds
                let startYear = instance.currentYear;
                if (startYear < config.yearStart) startYear = config.yearStart;
                if (startYear > config.yearEnd) startYear = config.yearEnd;

                // If the date was out of bounds, force Flatpickr to jump into range
                if (startYear !== instance.currentYear) {
                    instance.changeYear(startYear);
                }

                for (let i = config.yearStart; i <= config.yearEnd; i++) {
                    const option = document.createElement("option");
                    option.value = i;
                    option.text = i;
                    if (i === startYear) option.selected = true;
                    select.appendChild(option);
                }

                select.addEventListener("change", (e) => {
                    const selectedYear = parseInt(e.target.value);
                    instance.changeYear(selectedYear);
                });

                yearInput.style.display = "none";
                yearInput.parentNode.insertBefore(select, yearInput.nextSibling);

                // 2. SYNC: Update dropdown if year changes via month-jump or arrows
                instance.set("onYearChange", () => {
                    select.value = instance.currentYear;
                });
            }
        };
    };
};

// Global Select2 defaults + mobile-friendly dropdownParent
(function ($) {
    // 1. Set sensible defaults for every Select2
    $.fn.select2.defaults.set('width', '100%');

    // 2. Monkey-patch the constructor so every .select2({...}) call
    //    automatically receives a good dropdownParent
    var originalSelect2 = $.fn.select2;

    $.fn.select2 = function (options) {
        // If the first argument is an object (normal initialization)
        if (typeof options === 'object' || options === undefined) {
        options = options || {};

        // Only set dropdownParent if the caller did not already supply one
        if (!options.dropdownParent) {
            // Prefer the nearest stable container
            var $parent = this.closest('.modal, .modal-content, .form-group, .card, .panel, .collapse, .card-datatable, form, body');

            // Fallback to the direct parent if nothing better is found
            if ($parent.length === 0 || $parent.is('body')) {
            $parent = this.parent();
            }

            options.dropdownParent = $parent;
        }
        }

        // Call the original Select2
        return originalSelect2.call(this, options);
    };

    // Keep the original reference so plugins / advanced usage still work
    $.fn.select2.defaults = originalSelect2.defaults;
    $.fn.select2.amd = originalSelect2.amd;
})(jQuery);

(function() {
    // 1. Get the session lifetime from Laravel (converted from minutes to milliseconds)
    
    // const sessionLifetime = {{ config('session.lifetime') }} * 60 * 1000;
    const sessionLifetime = window.AppConfig.sessionLifetime;

    // 2. Set a warning buffer (e.g., show a warning 30 seconds before logout, or redirect exactly at 0)
    const redirectTimeoutSec = sessionLifetime;

    // 3. Start the countdown timer
    let logoutTimer = setTimeout(function() {
        // Log out the user by redirecting them to your login or explicit logout route
        window.location.href = "{{ route('login') }}?expired=1";
    }, redirectTimeoutSec);

    // Optional: Reset timer on AJAX calls (so active users don't get kicked out)
    $(document).ajaxComplete(function() {
        clearTimeout(logoutTimer);
        logoutTimer = setTimeout(function() {
            window.location.href = "{{ route('login') }}?expired=1";
        }, redirectTimeoutSec);
    });
})();

