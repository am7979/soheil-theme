(function(){
    function highlight(text, term){
        const safe = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        return text.replace(new RegExp('(' + safe + ')', 'gi'), '<mark>$1</mark>');
    }
    window.initLiveSearch = function(inputId, suggestionsId, opts){
        const input = document.getElementById(inputId);
        const container = document.getElementById(suggestionsId);
        if(!input || !container || !window.soheilSearch) return;
        const original = container.innerHTML;
        let timer;
        input.addEventListener('input', () => {
            const term = input.value.trim();
            clearTimeout(timer);
            if(term.length >= 3){
                timer = setTimeout(() => {
                    const params = new URLSearchParams({q: term});
                    if(opts && opts.type) params.set('type', opts.type);
                    if(opts && opts.ids) params.set('ids', opts.ids.join(','));
                    fetch(soheilSearch.endpoint + '?' + params.toString())
                        .then(r => r.json())
                        .then(items => {
                            let html = '<p class="text-xs font-bold uppercase tracking-wider p-2" style="color: var(--text-muted);">' + soheilSearch.resultsLabel + '</p>';
                            if(items.length){
                                html += items.map(it => '<a href="' + it.link + '" class="block p-2 text-sm rounded-md">' + highlight(it.title, term) + '</a>').join('');
                            } else {
                                html += '<span class="block p-2 text-sm">' + soheilSearch.noResults + '</span>';
                            }
                            container.innerHTML = html;
                        });
                }, 300);
            } else {
                container.innerHTML = original;
            }
        });
    };
    document.addEventListener('DOMContentLoaded', () => {
        window.initLiveSearch('search-input','search-suggestions');
    });
})();
