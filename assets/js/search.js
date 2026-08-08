/**
 * GomeraRD SRL - System-wide Interactive Search Engine
 * Handles live table filtering, global search auto-suggest dropdown, and cross-module navigation.
 */

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('globalSearchInput');
    const clearBtn = document.getElementById('clearSearchBtn');
    const dropdown = document.getElementById('searchResultsDropdown');
    let debounceTimer = null;

    if (!searchInput) return;

    // 1. Check URL parameters for pre-filled search term
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('search');
    if (searchParam) {
        searchInput.value = searchParam;
        if (clearBtn) clearBtn.classList.remove('d-none');
        filterPageTables(searchParam);
    }

    // 2. Event listener for search input
    searchInput.addEventListener('input', function () {
        const query = this.value.trim();

        // Toggle clear button
        if (clearBtn) {
            if (query.length > 0) {
                clearBtn.classList.remove('d-none');
            } else {
                clearBtn.classList.add('d-none');
            }
        }

        // Live filter current page tables immediately
        filterPageTables(query);

        // Fetch global results for dropdown if query has 2 or more chars
        clearTimeout(debounceTimer);
        if (query.length >= 2) {
            debounceTimer = setTimeout(() => {
                fetchGlobalSearch(query);
            }, 250);
        } else {
            hideDropdown();
        }
    });

    // 3. Clear button click event
    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            clearBtn.classList.add('d-none');
            filterPageTables('');
            hideDropdown();
            searchInput.focus();
        });
    }

    // 4. Keyboard navigation & shortcuts
    searchInput.addEventListener('keydown', function (e) {
        if (!dropdown || dropdown.style.display === 'none') return;

        const items = dropdown.querySelectorAll('.search-result-item');
        if (items.length === 0) return;

        let activeIndex = -1;
        items.forEach((item, index) => {
            if (item.classList.contains('active')) {
                activeIndex = index;
            }
        });

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (activeIndex < items.length - 1) {
                if (activeIndex >= 0) items[activeIndex].classList.remove('active');
                items[activeIndex + 1].classList.add('active');
                items[activeIndex + 1].scrollIntoView({ block: 'nearest' });
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (activeIndex > 0) {
                items[activeIndex].classList.remove('active');
                items[activeIndex - 1].classList.add('active');
                items[activeIndex - 1].scrollIntoView({ block: 'nearest' });
            }
        } else if (e.key === 'Enter') {
            if (activeIndex >= 0 && items[activeIndex]) {
                e.preventDefault();
                items[activeIndex].click();
            }
        } else if (e.key === 'Escape') {
            hideDropdown();
        }
    });

    // 5. Hide dropdown on outside click
    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && dropdown && !dropdown.contains(e.target)) {
            hideDropdown();
        }
    });

    /**
     * Filters all data tables on the current page in real-time
     */
    function filterPageTables(query) {
        const tables = document.querySelectorAll('table');
        const lowerQuery = query.toLowerCase();

        tables.forEach(table => {
            const tbody = table.querySelector('tbody');
            if (!tbody) return;

            const rows = tbody.querySelectorAll('tr:not(.no-search-results-row)');
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(lowerQuery)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Handle Empty / No results row
            let noResultsRow = tbody.querySelector('.no-search-results-row');
            if (visibleCount === 0 && rows.length > 0 && query !== '') {
                if (!noResultsRow) {
                    const colSpan = table.querySelectorAll('thead th').length || 10;
                    noResultsRow = document.createElement('tr');
                    noResultsRow.className = 'no-search-results-row';
                    noResultsRow.innerHTML = `
                        <td colspan="${colSpan}" class="text-center text-muted py-4">
                            <i class="fa-solid fa-magnifying-glass me-2 text-primary"></i>
                            No se encontraron resultados que coincidan con "<strong>${escapeHtml(query)}</strong>".
                        </td>
                    `;
                    tbody.appendChild(noResultsRow);
                } else {
                    noResultsRow.style.display = '';
                    noResultsRow.querySelector('strong').textContent = query;
                }
            } else if (noResultsRow) {
                noResultsRow.style.display = 'none';
            }

            // Update or display counter badge if container exists or create dynamically
            updateTableCounter(table, visibleCount, rows.length, query);
        });
    }

    /**
     * Updates or creates a result counter above tables
     */
    function updateTableCounter(table, visibleCount, totalCount, query) {
        const tableCustom = table.closest('.table-custom') || table.parentElement;
        if (!tableCustom) return;

        let infoBar = tableCustom.querySelector('.table-filter-info');
        if (query.trim() === '') {
            if (infoBar) infoBar.style.display = 'none';
            return;
        }

        if (!infoBar) {
            infoBar = document.createElement('div');
            infoBar.className = 'table-filter-info';
            tableCustom.insertBefore(infoBar, tableCustom.firstChild);
        }

        infoBar.style.display = 'flex';
        infoBar.innerHTML = `
            <i class="fa-solid fa-filter text-primary"></i>
            Filtro activo: <strong>"${escapeHtml(query)}"</strong> 
            <span class="badge bg-primary rounded-pill ms-2">${visibleCount} de ${totalCount} registros</span>
        `;
    }

    /**
     * Fetches global search results via AJAX
     */
    function fetchGlobalSearch(query) {
        fetch(`index.php?controller=Dashboard&action=searchJson&q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                renderDropdownResults(data, query);
            })
            .catch(err => {
                console.error('Error al realizar búsqueda global:', err);
            });
    }

    /**
     * Renders global search results inside dropdown
     */
    function renderDropdownResults(data, query) {
        if (!dropdown) return;

        let html = '';
        let totalResults = 0;

        // Group 1: Productos / Inventario
        if (data.productos && data.productos.length > 0) {
            totalResults += data.productos.length;
            html += `<div class="search-category-header"><i class="fa-solid fa-tire me-2"></i>Productos / Inventario (${data.productos.length})</div>`;
            data.productos.forEach(prod => {
                const stockBadgeClass = (parseInt(prod.stock) <= 5) ? 'bg-danger' : 'bg-success';
                html += `
                    <a href="index.php?controller=Productos&action=index&search=${encodeURIComponent(prod.nombre)}" class="search-result-item">
                        <div>
                            <span class="item-title">${escapeHtml(prod.nombre)} (${escapeHtml(prod.medida)})</span>
                            <span class="item-subtitle">Cód: ${escapeHtml(prod.codigo)} | Marca: ${escapeHtml(prod.marca)} | Cat: ${escapeHtml(prod.categoria)}</span>
                        </div>
                        <span class="badge ${stockBadgeClass} item-badge">Stock: ${prod.stock ?? 0}</span>
                    </a>
                `;
            });
        }

        // Group 2: Movimientos de Inventario
        if (data.movimientos && data.movimientos.length > 0) {
            totalResults += data.movimientos.length;
            html += `<div class="search-category-header"><i class="fa-solid fa-arrows-rotate me-2"></i>Movimientos (${data.movimientos.length})</div>`;
            data.movimientos.forEach(mov => {
                const isEntrada = mov.tipo_movimiento === 'entrada';
                const action = isEntrada ? 'entradas' : 'salidas';
                const badgeClass = isEntrada ? 'bg-success' : 'bg-danger';
                const icon = isEntrada ? 'fa-arrow-down' : 'fa-arrow-up';
                const label = isEntrada ? 'Entrada' : 'Salida';

                html += `
                    <a href="index.php?controller=Movimientos&action=${action}&search=${encodeURIComponent(mov.producto_nombre)}" class="search-result-item">
                        <div>
                            <span class="item-title"><i class="fa-solid ${icon} me-1 text-${isEntrada ? 'success' : 'danger'}"></i> ${escapeHtml(mov.producto_nombre)} (${escapeHtml(mov.medida)})</span>
                            <span class="item-subtitle">Fecha: ${escapeHtml(mov.fecha_movimiento)} ${mov.referencia ? '| Ref: ' + escapeHtml(mov.referencia) : ''}</span>
                        </div>
                        <span class="badge ${badgeClass} item-badge">${label}: ${mov.cantidad}</span>
                    </a>
                `;
            });
        }

        // Group 3: Facturas Emitidas
        if (data.facturas && data.facturas.length > 0) {
            totalResults += data.facturas.length;
            html += `<div class="search-category-header"><i class="fa-solid fa-file-invoice me-2"></i>Facturas (${data.facturas.length})</div>`;
            data.facturas.forEach(fac => {
                html += `
                    <a href="index.php?controller=Facturas&action=index&search=${encodeURIComponent(fac.numero_factura)}" class="search-result-item">
                        <div>
                            <span class="item-title"><i class="fa-solid fa-receipt me-1 text-primary"></i> ${escapeHtml(fac.numero_factura)} - ${escapeHtml(fac.cliente_nombre)}</span>
                            <span class="item-subtitle">NCF: ${escapeHtml(fac.ncf)} | Fecha: ${escapeHtml(fac.created_at)}</span>
                        </div>
                        <span class="badge bg-success item-badge">RD$ ${parseFloat(fac.total).toLocaleString('en-US', {minimumFractionDigits:2})}</span>
                    </a>
                `;
            });
        }

        // Group 4: Usuarios del Sistema
        if (data.usuarios && data.usuarios.length > 0) {
            totalResults += data.usuarios.length;
            html += `<div class="search-category-header"><i class="fa-solid fa-users me-2"></i>Usuarios (${data.usuarios.length})</div>`;
            data.usuarios.forEach(user => {
                html += `
                    <a href="index.php?controller=Usuarios&action=index&search=${encodeURIComponent(user.username)}" class="search-result-item">
                        <div>
                            <span class="item-title">${escapeHtml(user.nombre_completo)}</span>
                            <span class="item-subtitle">Usuario: @${escapeHtml(user.username)} | ${escapeHtml(user.email || 'Sin correo')}</span>
                        </div>
                        <span class="badge bg-primary item-badge">${escapeHtml(user.rol)}</span>
                    </a>
                `;
            });
        }

        if (totalResults === 0) {
            html = `
                <div class="text-center p-3 text-muted">
                    <i class="fa-solid fa-magnifying-glass me-2"></i>Sin resultados globales para "<strong>${escapeHtml(query)}</strong>"
                </div>
            `;
        }

        dropdown.innerHTML = html;
        dropdown.style.display = 'block';
    }

    function hideDropdown() {
        if (dropdown) {
            dropdown.style.display = 'none';
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});
