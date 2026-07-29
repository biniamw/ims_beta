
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


