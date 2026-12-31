(function () {
    var header = document.querySelector('.nf-header');
    if (!header) return;

    var burger = header.querySelector('[data-nf-open-menu]');
    var searchBtn = header.querySelector('[data-nf-toggle-search]');
    var searchInput = header.querySelector('.nf-search input');
    var subItems = header.querySelectorAll('.nf-nav__item--sub');

    function onScroll() {
        header.classList.toggle('nf-scrolled', window.scrollY > 40);
    }

    function setMenu(open) {
        header.classList.toggle('is-menu-open', open);
        burger.setAttribute('aria-expanded', open);
        document.body.style.overflow = open ? 'hidden' : '';
    }

    function setSearch(open) {
        header.classList.toggle('is-search-open', open);
        searchBtn.setAttribute('aria-expanded', open);
        if (open) searchInput.focus();
    }

    function closeSubs(except) {
        subItems.forEach(function (item) {
            if (item === except) return;
            item.classList.remove('is-open');
            item.querySelector('.nf-nav__link').setAttribute('aria-expanded', false);
        });
    }

    burger.addEventListener('click', function () { setMenu(true); });
    header.querySelectorAll('[data-nf-close-menu]').forEach(function (el) {
        el.addEventListener('click', function () { setMenu(false); });
    });
    searchBtn.addEventListener('click', function () {
        setSearch(!header.classList.contains('is-search-open'));
    });

    subItems.forEach(function (item) {
        var button = item.querySelector('.nf-nav__link');
        button.addEventListener('click', function () {
            closeSubs(item);
            button.setAttribute('aria-expanded', item.classList.toggle('is-open'));
        });
    });

    document.addEventListener('click', function (e) {
        if (!header.contains(e.target)) {
            closeSubs();
            setSearch(false);
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        setMenu(false);
        setSearch(false);
        closeSubs();
        // bảng con còn mở theo :focus-within nếu không bỏ focus
        if (header.contains(document.activeElement)) document.activeElement.blur();
    });

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();

// ----- sáng/tối và tiếng Việt/tiếng Anh: đổi ngay trên trình duyệt, lưu trong localStorage -----
(function () {
    var root = document.documentElement;
    var themeButton = document.querySelector('[data-nf-toggle-theme]');
    var langButton = document.querySelector('[data-nf-toggle-lang]');

    function save(key, value) {
        try { localStorage.setItem(key, value); } catch (e) {}
    }

    function applyTheme(light) {
        if (light) root.setAttribute('data-theme', 'light');
        else root.removeAttribute('data-theme');
        var meta = document.querySelector('meta[name="theme-color"]');
        if (meta) meta.setAttribute('content', light ? '#ffffff' : '#141414');
        if (themeButton) themeButton.querySelector('i').className = 'fa ' + (light ? 'fa-moon-o' : 'fa-sun-o');
    }

    function applyLang(en) {
        if (en) root.setAttribute('data-lang', 'en');
        else root.removeAttribute('data-lang');
        root.lang = en ? 'en' : 'vi';

        document.querySelectorAll('[data-en]').forEach(function (el) {
            if (el.dataset.vi === undefined) el.dataset.vi = el.textContent;
            el.textContent = en ? el.dataset.en : el.dataset.vi;
        });
        ['placeholder', 'aria-label'].forEach(function (name) {
            document.querySelectorAll('[data-en-' + name + ']').forEach(function (el) {
                var original = 'data-vi-' + name;
                if (!el.hasAttribute(original)) el.setAttribute(original, el.getAttribute(name) || '');
                el.setAttribute(name, el.getAttribute(en ? 'data-en-' + name : original));
            });
        });

        if (langButton) {
            langButton.textContent = en ? 'VI' : 'EN';
            langButton.setAttribute('aria-label', en ? 'Chuyển sang tiếng Việt' : 'Switch to English');
        }
        root.classList.add('nf-i18n-ready');
    }

    applyTheme(root.getAttribute('data-theme') === 'light');
    if (root.getAttribute('data-lang') === 'en') applyLang(true);

    if (themeButton) themeButton.addEventListener('click', function () {
        var light = root.getAttribute('data-theme') !== 'light';
        applyTheme(light);
        save('nf-theme', light ? 'light' : 'dark');
    });
    if (langButton) langButton.addEventListener('click', function () {
        var en = root.getAttribute('data-lang') !== 'en';
        applyLang(en);
        save('nf-lang', en ? 'en' : 'vi');
    });
})();

/* poster chỉ tải khi gần tới màn hình */
(function () {
    var posters = document.querySelectorAll('[data-nf-bg]');

    function show(el) {
        el.style.background = 'url("' + el.getAttribute('data-nf-bg') + '")';
        el.removeAttribute('data-nf-bg');
    }

    if (!('IntersectionObserver' in window)) {
        Array.prototype.forEach.call(posters, show);
        return;
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target);
                show(entry.target);
            }
        });
    }, { rootMargin: '300px 0px' });

    Array.prototype.forEach.call(posters, function (el) {
        observer.observe(el);
    });
})();
