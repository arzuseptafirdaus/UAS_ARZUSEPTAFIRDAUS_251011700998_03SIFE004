{{--
From Uiverse.io by cosnametv - https://uiverse.io/cosnametv/spotty-starfish-76
MIT License, Copyright (c) cosnametv (Joseph Waweru)
--}}

<style>
    .akai-pulse-loader {
        --color: #c81d25;
        --size: 70px;
        width: var(--size);
        height: var(--size);
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 5px;
    }

    .akai-pulse-loader span {
        width: 100%;
        height: 100%;
        background-color: var(--color);
        animation: akai-pulse-blink 0.6s alternate infinite linear;
    }

    .akai-pulse-loader span:nth-child(1) {
        animation-delay: 0ms;
    }

    .akai-pulse-loader span:nth-child(2) {
        animation-delay: 200ms;
    }

    .akai-pulse-loader span:nth-child(3) {
        animation-delay: 300ms;
    }

    .akai-pulse-loader span:nth-child(4) {
        animation-delay: 400ms;
    }

    .akai-pulse-loader span:nth-child(5) {
        animation-delay: 500ms;
    }

    .akai-pulse-loader span:nth-child(6) {
        animation-delay: 600ms;
    }

    @keyframes akai-pulse-blink {
        0% {
            opacity: 0.3;
            transform: scale(0.5) rotate(5deg);
        }

        50% {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<div
    id="akaiGlobalLoader"
    aria-hidden="true"
    class="fixed inset-0 z-[9999] bg-[#0c0b0a]/90 backdrop-blur-sm hidden opacity-0 pointer-events-none flex-col items-center justify-center gap-5 transition-opacity duration-200 ease-out"
>
    <div class="akai-pulse-loader">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>
    <p class="font-space text-[10px] font-semibold tracking-[0.28em] uppercase text-stone-400">
        Akai Ramen <span class="text-[#c81d25] font-jp ml-1">赤ラーメン</span>
    </p>
</div>

<script>
    (function () {
        const loader = document.getElementById('akaiGlobalLoader');
        if (!loader) return;

        let hideTimer = null;

        const showLoader = () => {
            if (hideTimer) clearTimeout(hideTimer);
            loader.classList.remove('hidden', 'pointer-events-none');
            loader.classList.add('flex');
            requestAnimationFrame(() => {
                loader.classList.remove('opacity-0');
            });
        };

        const hideLoader = () => {
            loader.classList.add('opacity-0', 'pointer-events-none');
            hideTimer = setTimeout(() => {
                loader.classList.add('hidden');
                loader.classList.remove('flex');
            }, 220);
        };

        window.showAkaiLoader = showLoader;
        window.hideAkaiLoader = hideLoader;

        window.addEventListener('pageshow', (e) => {
            if (e.persisted) hideLoader();
        });

        window.addEventListener('hashchange', hideLoader);

        document.addEventListener('submit', (e) => {
            if (e.defaultPrevented) return;
            const form = e.target;
            if (form && form.getAttribute('target') === '_blank') return;
            showLoader();
        });

        const nativeSubmit = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.submit = function () {
            if (this.getAttribute('target') !== '_blank') {
                showLoader();
            }
            return nativeSubmit.apply(this, arguments);
        };

        document.addEventListener('click', (e) => {
            if (e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            const link = e.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href') || '';
            if (
                !href ||
                href.startsWith('#') ||
                href.startsWith('javascript:') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                link.getAttribute('target') === '_blank' ||
                link.hasAttribute('download')
            ) {
                return;
            }

            if (link.origin !== window.location.origin) return;

            const isSamePageHash =
                link.pathname === window.location.pathname &&
                link.search === window.location.search &&
                link.hash !== '';

            if (isSamePageHash) return;

            showLoader();
        });
    })();
</script>