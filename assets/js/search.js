(function(){
    function highlight(text, term){
        const safe = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        return text.replace(new RegExp('(' + safe + ')', 'gi'), '<mark>$1</mark>');
    }
    window.initLiveSearch = function(inputId, suggestionsId, opts){
        const input = document.getElementById(inputId);
        const container = document.getElementById(suggestionsId);
        if(!input || !container || !window.soheilSearch) return;
        const filterForm = opts?.filterForm ? document.getElementById(opts.filterForm) : document.getElementById('search-filter-form');
        const original = container.innerHTML;
        const cache = new Map();
        let timer;
        let controller;

        const debounce = opts?.debounce ?? window.soheilSearch.debounce ?? 300;
        const minLength = opts?.minLength ?? window.soheilSearch.minLength ?? 3;
        const fuzzy = opts?.fuzzy === true;

        function render(term, items){
            const label = fuzzy ? soheilSearch.similarLabel : soheilSearch.resultsLabel;
            let html = '<p class="text-xs font-bold uppercase tracking-wider p-2" style="color: var(--text-muted);">' + label + '</p>';
            if(items.length){
                html += items.map(it => '<a href="' + it.link + '" class="block p-2 text-sm rounded-md">' + highlight(it.title, term) + '</a>').join('');
            } else {
                html += '<span class="block p-2 text-sm">' + soheilSearch.noResults + '</span>';
            }
            container.innerHTML = html;
        }

        input.addEventListener('input', () => {
            const term = input.value.trim();
            clearTimeout(timer);
            if(term.length >= minLength){
                timer = setTimeout(() => {
                    const filterParams = filterForm ? new URLSearchParams(new FormData(filterForm)) : null;
                    const cacheKey = term + ':' + (opts?.type || '') + ':' + (opts?.ids?.join(',') || '') + ':' + (fuzzy ? '1' : '0') + ':' + (filterParams ? filterParams.toString() : '');
                    if(cache.has(cacheKey)){
                        render(term, cache.get(cacheKey));
                        return;
                    }
                    if(controller) controller.abort();
                    controller = new AbortController();
                    const params = new URLSearchParams({q: term});
                    if(opts && opts.type) params.set('post_type', opts.type);
                    if(opts && opts.ids) params.set('ids', opts.ids.join(','));
                    if(fuzzy) params.set('fuzzy','1');
                    if(filterParams){
                        filterParams.forEach((v,k)=>params.append(k,v));
                    }
                    fetch(soheilSearch.endpoint + '?' + params.toString(), {signal: controller.signal})
                        .then(r => r.json())
                        .then(items => {
                            cache.set(cacheKey, items);
                            render(term, items);
                        })
                        .catch(() => {});
                }, debounce);
            } else {
                container.innerHTML = original;
            }
        });
    };
    document.addEventListener('DOMContentLoaded', () => {
        window.initLiveSearch('search-input','search-suggestions');
    });
})();
