// theme.js - simple theme toggle with persistence
(function(){
    const root = document.documentElement;
    const toggleId = 'theme-toggle';
    const storageKey = 'ppa_theme';

    function applyTheme(theme){
        if(theme === 'light') root.setAttribute('data-theme', 'light');
        else root.removeAttribute('data-theme');
        const btn = document.getElementById(toggleId);
        if(btn) btn.textContent = theme === 'light' ? '🌙' : '☀️';
    }

    function getPreferred(){
        const saved = localStorage.getItem(storageKey);
        if(saved) return saved;
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
    }

    document.addEventListener('DOMContentLoaded', ()=>{
        const current = getPreferred();
        applyTheme(current);

        const btn = document.getElementById(toggleId);
        if(!btn) return;
        btn.addEventListener('click', ()=>{
            const isLight = document.documentElement.getAttribute('data-theme') === 'light';
            const next = isLight ? 'dark' : 'light';
            if(next === 'light') root.setAttribute('data-theme','light'); else root.removeAttribute('data-theme');
            localStorage.setItem(storageKey, next);
            applyTheme(next);
        });
    });
})();
