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
        let currentPage = 1;
        let totalPages = 1;

        const debounce = opts?.debounce ?? window.soheilSearch.debounce ?? 300;
        const minLength = opts?.minLength ?? window.soheilSearch.minLength ?? 3;
        const fuzzy = opts?.fuzzy === true;
        const perPage = opts?.perPage ?? 5;
        let activeIndex = -1;

        function updateActive(){
            const links = container.querySelectorAll('.live-results a');
            links.forEach((el,i)=>{
                if(i===activeIndex){
                    el.classList.add('active');
                    el.setAttribute('aria-selected','true');
                    input.setAttribute('aria-activedescendant', el.id);
                    el.scrollIntoView({block:'nearest'});
                }else{
                    el.classList.remove('active');
                    el.setAttribute('aria-selected','false');
                }
            });
            if(activeIndex===-1){
                input.removeAttribute('aria-activedescendant');
            }
        }

        function render(term, items, append){
            const label = fuzzy ? soheilSearch.similarLabel : soheilSearch.resultsLabel;
            if(!append){
                container.innerHTML = '<p class="text-xs font-bold uppercase tracking-wider p-2" style="color: var(--text-muted);">' + label + '</p>' + '<div class="live-results"></div><div class="load-more"></div>';
            }
            const resultsEl = container.querySelector('.live-results');
            const idxOffset = append ? resultsEl.querySelectorAll('a').length : 0;
            const html = items.map((it,i) => {
                const id = suggestionsId + '-item-' + (idxOffset + i);
                return '<a id="' + id + '" role="option" aria-selected="false" href="' + it.link + '" class="block p-2 text-sm rounded-md">' + highlight(it.title, term) + '</a>';
            }).join('');
            if(append){
                resultsEl.insertAdjacentHTML('beforeend', html);
            }else{
                if(items.length){
                    resultsEl.innerHTML = html;
                }else{
                    resultsEl.innerHTML = '<span class="block p-2 text-sm">' + soheilSearch.noResults + '</span>';
                }
            }
            const loadMoreEl = container.querySelector('.load-more');
            if(currentPage < totalPages){
                loadMoreEl.innerHTML = '<button type="button" class="w-full p-2 text-sm" style="color: var(--accent-2);">' + soheilSearch.loadMore + '</button>';
                const btn = loadMoreEl.querySelector('button');
                btn.addEventListener('click', () => {
                    btn.disabled = true;
                    btn.textContent = soheilSearch.loading;
                    fetchResults(term, currentPage + 1, true);
                }, { once: true });
            } else {
                loadMoreEl.innerHTML = '';
            }
            if(!append){
                activeIndex = -1;
            }
            updateActive();
        }

        function fetchResults(term, page, append){
            const filterParams = filterForm ? new URLSearchParams(new FormData(filterForm)) : null;
            const cacheKey = term + ':' + page + ':' + (opts?.type || '') + ':' + (opts?.ids?.join(',') || '') + ':' + (fuzzy ? '1' : '0') + ':' + (filterParams ? filterParams.toString() : '');
            if(cache.has(cacheKey)){
                const data = cache.get(cacheKey);
                totalPages = data.total_pages;
                currentPage = page;
                render(term, data.items, append);
                return;
            }
            if(controller) controller.abort();
            controller = new AbortController();
            const params = new URLSearchParams({q: term,page,per_page: perPage});
            if(opts && opts.type) params.set('post_type', opts.type);
            if(opts && opts.ids) params.set('ids', opts.ids.join(','));
            if(fuzzy) params.set('fuzzy','1');
            if(filterParams){
                filterParams.forEach((v,k)=>params.append(k,v));
            }
            const startTime = performance.now();
            if(window.performance && performance.mark){
                performance.mark('live-search-start');
            }
            fetch(soheilSearch.endpoint + '?' + params.toString(), {signal: controller.signal})
                .then(r => r.json())
                .then(data => {
                    cache.set(cacheKey, data);
                    totalPages = data.total_pages;
                    currentPage = page;
                    render(term, data.items, append);
                })
                .catch(() => {})
                .finally(() => {
                    const latency = performance.now() - startTime;
                    if(window.performance && performance.mark){
                        performance.mark('live-search-end');
                        performance.measure('live-search-fetch', 'live-search-start', 'live-search-end');
                    }
                    console.log('Live search request latency: ' + latency.toFixed(2) + 'ms');
                });
        }

        input.addEventListener('input', () => {
            const term = input.value.trim();
            clearTimeout(timer);
            if(term.length >= minLength){
                timer = setTimeout(() => {
                    currentPage = 1;
                    totalPages = 1;
                    fetchResults(term, 1);
                }, debounce);
            } else {
                container.innerHTML = original;
                activeIndex = -1;
                updateActive();
            }
        });
        input.addEventListener('keydown', (e) => {
            const links = container.querySelectorAll('.live-results a');
            if(!links.length) return;
            if(e.key === 'ArrowDown'){
                e.preventDefault();
                activeIndex = (activeIndex + 1) % links.length;
                updateActive();
            } else if(e.key === 'ArrowUp'){
                e.preventDefault();
                activeIndex = (activeIndex - 1 + links.length) % links.length;
                updateActive();
            } else if(e.key === 'Enter'){
                if(activeIndex >= 0){
                    e.preventDefault();
                    links[activeIndex].click();
                }
            }
        });
    };
    document.addEventListener('DOMContentLoaded', () => {
        window.initLiveSearch('search-input','search-suggestions');
    });
})();
