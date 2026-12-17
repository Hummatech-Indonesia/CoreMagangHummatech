<style>
    .cselect-wrap {
        position: relative;
        display: block;
        width: 100%;
    }

    .cselect-wrap.cselect-filter {
        width: 185px;
        flex-shrink: 0;
    }

    .cselect-wrap.cselect-filter-sm {
        width: 165px;
        flex-shrink: 0;
    }

    .cselect-wrap.cselect-filter-sm .cselect-trigger {
        height: 42px;
    }

    .cselect-native {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        margin: 0 !important;
        opacity: 0 !important;
        pointer-events: none !important;
        border: 0 !important;
        left: 50%;
        bottom: 0;
    }

    .cselect-trigger {
        width: 100%;
        height: 44px;
        padding: 0 38px 0 14px;
        background: #ffffff;
        border: 1px solid #e5e9f2;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 400;
        color: #1f2937;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        cursor: pointer;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        position: relative;
        user-select: none;
    }

    .cselect-trigger:hover {
        border-color: #cbd5e1;
        background: #fafcff;
    }

    .cselect-trigger:focus,
    .cselect-wrap.is-open .cselect-trigger {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        background: #ffffff;
    }

    .cselect-wrap.is-invalid .cselect-trigger {
        border-color: #ef4444;
    }

    .cselect-wrap.is-invalid ~ .invalid-feedback {
        display: block;
    }

    .cselect-label {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex: 1;
        min-width: 0;
    }

    .cselect-label.is-placeholder {
        color: #9ca3af;
    }

    .cselect-chevron {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        width: 16px;
        height: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        transition: transform 0.18s ease, color 0.15s ease;
    }

    .cselect-wrap.is-open .cselect-chevron {
        transform: translateY(-50%) rotate(180deg);
        color: #2563eb;
    }

    .cselect-menu {
        position: fixed;
        z-index: 1085;
        background: #ffffff;
        border: 1px solid #e5e9f2;
        border-radius: 12px;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14);
        padding: 6px;
        display: none;
        flex-direction: column;
        gap: 4px;
        animation: cselectFadeIn 0.14s ease-out;
    }

    .cselect-menu.is-open {
        display: flex;
    }

    @keyframes cselectFadeIn {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .cselect-search-wrap {
        position: relative;
        padding: 2px 2px 4px;
        border-bottom: 1px solid #f1f5f9;
    }

    .cselect-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-54%);
        color: #9ca3af;
        width: 14px;
        height: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .cselect-search {
        width: 100%;
        height: 36px;
        padding: 0 10px 0 32px;
        border: 1px solid #e5e9f2;
        border-radius: 8px;
        font-size: 13px;
        color: #1f2937;
        background: #f8fafc;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .cselect-search:focus {
        border-color: #2563eb;
        background: #ffffff;
    }

    .cselect-list {
        max-height: 240px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 2px 0;
    }

    .cselect-list::-webkit-scrollbar {
        width: 6px;
    }

    .cselect-list::-webkit-scrollbar-track {
        background: transparent;
    }

    .cselect-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .cselect-option {
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 13.5px;
        color: #374151;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        transition: background-color 0.12s ease, color 0.12s ease;
        line-height: 1.35;
    }

    .cselect-option:hover,
    .cselect-option.is-hover {
        background: #f1f5f9;
        color: #111827;
    }

    .cselect-option.is-selected {
        background: #eff6ff;
        color: #2563eb;
        font-weight: 600;
    }

    .cselect-option.is-selected:hover,
    .cselect-option.is-selected.is-hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .cselect-option-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex: 1;
        min-width: 0;
    }

    .cselect-check {
        width: 15px;
        height: 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        flex-shrink: 0;
        opacity: 0;
    }

    .cselect-option.is-selected .cselect-check {
        opacity: 1;
    }

    .cselect-empty {
        padding: 14px 12px;
        text-align: center;
        font-size: 13px;
        color: #9ca3af;
    }

    @media (max-width: 768px) {
        .cselect-wrap.cselect-filter,
        .cselect-wrap.cselect-filter-sm {
            width: 100%;
            min-width: 0;
        }
    }
</style>

<script>
    (function () {
        if (window.__cselectInitialized) return;
        window.__cselectInitialized = true;

        const openInstances = [];
        const nativeValueDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');

        function closeAll(except) {
            openInstances.forEach(function (inst) {
                if (inst !== except && inst.isOpen) {
                    inst.close();
                }
            });
        }

        function enhanceSelect(select) {
            if (!select || select.dataset.cselectBound === '1') return;
            select.dataset.cselectBound = '1';

            const isFilterSm = select.classList.contains('plg-select');
            const isFilter = isFilterSm || select.classList.contains('ps-select') || select.classList.contains('kp-select');
            const isInvalid = select.classList.contains('is-invalid');
            const hasSearch = select.options.length > 6;

            const wrap = document.createElement('div');
            wrap.className = 'cselect-wrap' + (isFilterSm ? ' cselect-filter-sm' : (isFilter ? ' cselect-filter' : '')) + (isInvalid ? ' is-invalid' : '');

            select.parentNode.insertBefore(wrap, select);
            wrap.appendChild(select);
            select.classList.add('cselect-native');
            select.tabIndex = -1;

            const trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'cselect-trigger';
            trigger.setAttribute('aria-haspopup', 'listbox');
            trigger.setAttribute('aria-expanded', 'false');

            const labelEl = document.createElement('span');
            labelEl.className = 'cselect-label';
            const chevronEl = document.createElement('span');
            chevronEl.className = 'cselect-chevron';
            chevronEl.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>';
            trigger.appendChild(labelEl);
            trigger.appendChild(chevronEl);
            wrap.appendChild(trigger);

            const menu = document.createElement('div');
            menu.className = 'cselect-menu';
            menu.setAttribute('role', 'listbox');

            let searchInput = null;
            if (hasSearch) {
                const searchWrap = document.createElement('div');
                searchWrap.className = 'cselect-search-wrap';
                searchWrap.innerHTML = '<span class="cselect-search-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></span>';
                searchInput = document.createElement('input');
                searchInput.type = 'text';
                searchInput.className = 'cselect-search';
                searchInput.placeholder = 'Cari pilihan...';
                searchInput.autocomplete = 'off';
                searchWrap.appendChild(searchInput);
                menu.appendChild(searchWrap);
            }

            const listEl = document.createElement('div');
            listEl.className = 'cselect-list';
            menu.appendChild(listEl);

            const menuHost = select.closest('.modal') || document.body;
            menuHost.appendChild(menu);

            let hoverIdx = -1;

            const inst = {
                isOpen: false,
                sync: syncFromSelect,
                open: openMenu,
                close: closeMenu,
            };
            openInstances.push(inst);

            function renderOptions(filterText) {
                const query = (filterText || '').trim().toLowerCase();
                const currentVal = select.value;
                listEl.innerHTML = '';
                hoverIdx = -1;

                let matchCount = 0;
                Array.from(select.options).forEach(function (opt) {
                    const text = opt.textContent.trim();
                    if (query && !text.toLowerCase().includes(query)) return;

                    matchCount++;
                    const item = document.createElement('div');
                    item.className = 'cselect-option' + (opt.value === currentVal ? ' is-selected' : '');
                    item.dataset.value = opt.value;
                    item.setAttribute('role', 'option');
                    item.setAttribute('aria-selected', opt.value === currentVal ? 'true' : 'false');

                    const textSpan = document.createElement('span');
                    textSpan.className = 'cselect-option-text';
                    textSpan.textContent = text;
                    textSpan.title = text;

                    const checkIcon = document.createElement('span');
                    checkIcon.className = 'cselect-check';
                    checkIcon.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';

                    item.appendChild(textSpan);
                    item.appendChild(checkIcon);

                    item.addEventListener('click', function (e) {
                        e.stopPropagation();
                        const changed = select.value !== opt.value;
                        nativeValueDesc.set.call(select, opt.value);
                        syncFromSelect();
                        closeMenu();
                        trigger.focus();
                        if (changed) {
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });

                    listEl.appendChild(item);
                });

                if (matchCount === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'cselect-empty';
                    empty.textContent = 'Pilihan tidak ditemukan';
                    listEl.appendChild(empty);
                }
            }

            function syncFromSelect() {
                const selectedOpt = select.options[select.selectedIndex];
                const text = selectedOpt ? selectedOpt.textContent.trim() : '';
                const isPlaceholder = !selectedOpt || selectedOpt.value === '';
                labelEl.textContent = text || 'Pilih...';
                labelEl.classList.toggle('is-placeholder', isPlaceholder && !isFilter);
            }

            function positionMenu() {
                const rect = trigger.getBoundingClientRect();
                const menuHeight = Math.min(310, menu.scrollHeight || 260);
                const spaceBelow = window.innerHeight - rect.bottom - 12;
                const spaceAbove = rect.top - 12;
                const openUp = spaceBelow < menuHeight && spaceAbove > spaceBelow;

                menu.style.width = Math.max(rect.width, 180) + 'px';
                menu.style.left = Math.min(rect.left, window.innerWidth - Math.max(rect.width, 180) - 8) + 'px';

                if (openUp) {
                    menu.style.top = 'auto';
                    menu.style.bottom = (window.innerHeight - rect.top + 6) + 'px';
                } else {
                    menu.style.bottom = 'auto';
                    menu.style.top = (rect.bottom + 6) + 'px';
                }
            }

            function openMenu() {
                closeAll(inst);
                inst.isOpen = true;
                wrap.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                if (searchInput) searchInput.value = '';
                renderOptions('');
                menu.classList.add('is-open');
                positionMenu();

                const selectedEl = listEl.querySelector('.is-selected');
                if (selectedEl) {
                    selectedEl.scrollIntoView({ block: 'nearest' });
                }

                if (searchInput) {
                    setTimeout(function () { searchInput.focus(); }, 10);
                }
            }

            function closeMenu() {
                if (!inst.isOpen) return;
                inst.isOpen = false;
                wrap.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
                menu.classList.remove('is-open');
            }

            function moveHover(delta) {
                const items = Array.from(listEl.querySelectorAll('.cselect-option'));
                if (!items.length) return;
                items.forEach(function (el) { el.classList.remove('is-hover'); });
                hoverIdx = (hoverIdx + delta + items.length) % items.length;
                items[hoverIdx].classList.add('is-hover');
                items[hoverIdx].scrollIntoView({ block: 'nearest' });
            }

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (inst.isOpen) {
                    closeMenu();
                } else {
                    openMenu();
                }
            });

            trigger.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    if (!inst.isOpen) {
                        openMenu();
                    } else if (e.key === 'ArrowDown') {
                        moveHover(1);
                    } else if (e.key === 'ArrowUp') {
                        moveHover(-1);
                    } else if (e.key === 'Enter') {
                        const hovered = listEl.querySelector('.cselect-option.is-hover');
                        if (hovered) hovered.click();
                    }
                } else if (e.key === 'Escape') {
                    closeMenu();
                }
            });

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    renderOptions(this.value);
                });
                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        moveHover(1);
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        moveHover(-1);
                    } else if (e.key === 'Enter') {
                        e.preventDefault();
                        const target = listEl.querySelector('.cselect-option.is-hover') || listEl.querySelector('.cselect-option');
                        if (target) target.click();
                    } else if (e.key === 'Escape') {
                        closeMenu();
                        trigger.focus();
                    }
                });
            }

            // Intercept programmatic select.value = '...' so UI stays in sync
            Object.defineProperty(select, 'value', {
                configurable: true,
                get: function () {
                    return nativeValueDesc.get.call(this);
                },
                set: function (val) {
                    nativeValueDesc.set.call(this, val);
                    syncFromSelect();
                }
            });

            select.addEventListener('change', syncFromSelect);
            syncFromSelect();
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.cselect-wrap') && !e.target.closest('.cselect-menu')) {
                closeAll(null);
            }
        });

        window.addEventListener('resize', function () { closeAll(null); });
        window.addEventListener('scroll', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('cselect-list')) return;
            closeAll(null);
        }, true);

        function initAll() {
            document.querySelectorAll('select.ps-select, select.kp-select, select.plg-select, select.ps-input, select.kp-input').forEach(enhanceSelect);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAll);
        } else {
            initAll();
        }
    })();
</script>
