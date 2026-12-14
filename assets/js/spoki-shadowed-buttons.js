(function () {
    function spokiButtonsCss() {
        if (typeof window.spokiButtonsCss === 'string') {
            return window.spokiButtonsCss;
        }
        const legacyStyle = document.getElementById('spoki-style-buttons');
        return legacyStyle ? legacyStyle.innerHTML : '';
    }

    function shadowSpokiButtons() {
        const css = spokiButtonsCss().replace(/(\r\n|\n|\r)/gm, '');
        Array.from(document.getElementsByClassName('spoki-shadowed-button')).forEach(el => {
            if (el.shadowRoot) {
                return;
            }
            const content = document.importNode(el, true);
            const shadowRoot = el.attachShadow({mode: 'open'});
            el.innerHTML = '';
            el.className = el.className.replace('spoki-shadowed-button', '');
            const style = document.createElement('style');
            style.textContent = css;
            shadowRoot.appendChild(style);
            shadowRoot.appendChild(content.firstChild);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', shadowSpokiButtons);
    } else {
        shadowSpokiButtons();
    }
})();
