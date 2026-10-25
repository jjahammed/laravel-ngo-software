(function () {
    var STORAGE_KEY = 'site_lang_choice';
    var HIDDEN_CONTAINER_ID = 'google_translate_element';

    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(^|;\\s*)' + name + '=([^;]*)'));
        return match ? decodeURIComponent(match[2]) : '';
    }

    function getLangChoice() {
        return localStorage.getItem(STORAGE_KEY) || 'bn';
    }

    function isEnglishMode() {
        return getLangChoice() === 'en' || getCookie('googtrans') === '/bn/en';
    }

    function isBanglaMode() {
        return !isEnglishMode();
    }

    function clearGoogleTranslateCookies() {
        var host = window.location.hostname.replace(/^www\./, '');
        var domains = ['', window.location.hostname, '.' + window.location.hostname, host, '.' + host];

        domains.forEach(function (domain) {
            var suffix = domain ? '; domain=' + domain : '';
            document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/' + suffix;
        });
    }

    function updateLangLabels() {
        var isEn = !isBanglaMode();
        var menuLabel = document.querySelector('.menu-lang-switcher .lang-menu-label');
        var headerLabel = document.getElementById('HeaderLangLabel');

        if (menuLabel) {
            menuLabel.textContent = isEn ? 'Language' : 'ভাষা';
        }

        if (headerLabel) {
            headerLabel.textContent = isEn ? 'Bangabda' : 'বঙ্গাব্দ';
        }

        var locationLabel = document.getElementById('HeaderLocation');
        if (locationLabel) {
            locationLabel.textContent = isEn ? 'Dhaka' : 'ঢাকা';
        }
    }

    function fixBodyPosition() {
        document.body.style.setProperty('top', '0', 'important');
        document.body.style.setProperty('margin-top', '0', 'important');
        document.body.style.setProperty('position', 'static', 'important');
        document.documentElement.style.setProperty('margin-top', '0', 'important');
    }

    function hideGoogleUI() {
        fixBodyPosition();

        document.querySelectorAll(
            'iframe.goog-te-banner-frame, .goog-te-banner-frame, #goog-gt-tt, .goog-te-balloon-frame, .goog-te-gadget-icon, .goog-logo-link, img.goog-te-gadget-icon'
        ).forEach(function (el) {
            el.style.setProperty('display', 'none', 'important');
            el.style.setProperty('visibility', 'hidden', 'important');
            el.style.setProperty('height', '0', 'important');
            el.style.setProperty('width', '0', 'important');
        });

        document.querySelectorAll('body > .skiptranslate').forEach(function (el) {
            if (el.id === HIDDEN_CONTAINER_ID || el.classList.contains('google-translate-hidden')) {
                return;
            }

            el.style.setProperty('position', 'absolute', 'important');
            el.style.setProperty('left', '-9999px', 'important');
            el.style.setProperty('height', '0', 'important');
            el.style.setProperty('overflow', 'hidden', 'important');
            el.style.setProperty('opacity', '0', 'important');
            el.style.setProperty('pointer-events', 'none', 'important');
        });
    }

    function triggerEnglishTranslation() {
        var combo = document.querySelector('#' + HIDDEN_CONTAINER_ID + ' .goog-te-combo, select.goog-te-combo');

        if (combo && combo.value !== 'en') {
            combo.value = 'en';
            combo.dispatchEvent(new Event('change'));
        }
    }

    function loadGoogleTranslateScript() {
        if (window.__googleTranslateLoaded) {
            triggerEnglishTranslation();
            hideGoogleUI();
            return;
        }

        window.__googleTranslateLoaded = true;

        window.googleTranslateElementInit = function () {
            new google.translate.TranslateElement({
                pageLanguage: 'bn',
                includedLanguages: 'bn,en',
                autoDisplay: false
            }, HIDDEN_CONTAINER_ID);

            document.body.style.top = '0px';

            setTimeout(function () {
                triggerEnglishTranslation();
                hideGoogleUI();
            }, 400);

            setTimeout(hideGoogleUI, 1200);
            setTimeout(hideGoogleUI, 2500);
        };

        var script = document.createElement('script');
        script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        document.head.appendChild(script);
    }

    function setGoogleTranslate(lang) {
        localStorage.setItem(STORAGE_KEY, lang);

        if (lang === 'en') {
            document.cookie = 'googtrans=/bn/en; path=/;';
            document.cookie = 'googtrans=/bn/en; path=/; domain=' + window.location.hostname;
        } else {
            clearGoogleTranslateCookies();
        }

        window.location.reload();
    }

    function syncTranslateOnLoad() {
        var choice = getLangChoice();

        if (choice === 'en') {
            if (getCookie('googtrans') !== '/bn/en') {
                document.cookie = 'googtrans=/bn/en; path=/;';
                document.cookie = 'googtrans=/bn/en; path=/; domain=' + window.location.hostname;
                window.location.reload();
            }
            return;
        }

        if (getCookie('googtrans')) {
            clearGoogleTranslateCookies();
            window.location.reload();
        }
    }

    function updateHeaderClock() {
        var clockEl = document.getElementById('Clock');
        var dateEl = document.getElementById('Date');

        if (!clockEl || !dateEl) {
            return;
        }

        var date = new Date();
        var hours = date.getHours();
        var minutes = date.getMinutes();
        var seconds = date.getSeconds();
        var day = date.getDay();
        var dayMonth = date.getDate();
        var month = date.getMonth();
        var year = date.getFullYear();
        var session = 'AM';

        if (hours === 0) {
            hours = 12;
        }

        if (hours > 12) {
            hours = hours - 12;
            session = 'PM';
        }

        hours = hours < 10 ? '0' + hours : hours;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;

        if (isBanglaMode()) {
            var toBn = function (n) {
                return n.toString().replace(/\d/g, function (d) {
                    return '০১২৩৪৫৬৭৮৯'[d];
                });
            };
            var bnDays = ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'];
            var bnMonths = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];
            var bnSession = session === 'PM' ? 'পিএম' : 'এএম';

            clockEl.innerText = toBn(hours) + ':' + toBn(minutes) + ':' + toBn(seconds) + ' ' + bnSession;
            dateEl.innerText = bnDays[day] + ', ' + toBn(dayMonth) + ' ' + bnMonths[month] + ' ' + toBn(year);
        } else {
            var enDays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var enMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

            clockEl.innerText = hours + ':' + minutes + ':' + seconds + ' ' + session;
            dateEl.innerText = enDays[day] + ', ' + dayMonth + ' ' + enMonths[month] + ' ' + year;
        }
    }

    function startHeaderClock() {
        updateHeaderClock();
        updateLangLabels();
        window.setInterval(updateHeaderClock, 1000);
    }

    window.setSiteLanguage = setGoogleTranslate;
    window.isSiteBanglaMode = isBanglaMode;
    window.isSiteEnglishMode = isEnglishMode;
    window.updateHeaderClock = updateHeaderClock;
    window.hideGoogleUI = hideGoogleUI;

    syncTranslateOnLoad();

    if (isEnglishMode()) {
        loadGoogleTranslateScript();
        window.setInterval(hideGoogleUI, 800);
    }

    document.addEventListener('DOMContentLoaded', function () {
        startHeaderClock();

        document.addEventListener('click', function (e) {
            var el = e.target.closest('[data-site-lang]');
            if (!el) {
                return;
            }

            e.preventDefault();
            e.stopPropagation();
            setGoogleTranslate(el.getAttribute('data-site-lang'));
        });

        var active = getLangChoice();
        document.querySelectorAll('[data-site-lang="' + active + '"]').forEach(function (el) {
            el.classList.add('active-lang');
        });

        if (isEnglishMode()) {
            hideGoogleUI();
        }
    });
})();
