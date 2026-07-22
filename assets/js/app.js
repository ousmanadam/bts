/**
 * Application Core JS
 * Handles Live Search, Sidebar, and selective AJAX Form Submissions
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. INITIALISATION DU LIVE SEARCH ---
    function initLiveSearch() {
        const searchInputs = {
            'liveSearch': {
                target: '.table-responsive tbody',
                countBadge: 'totalCountBadge',
                itemType: 'tr'
            },
            'liveSearchReports': {
                target: 'select[name="id_stagiaire"]',
                itemType: 'option'
            }
        };

        for (const [id, config] of Object.entries(searchInputs)) {
            const input = document.getElementById(id);
            const targetElement = document.querySelector(config.target);
            
            if (input && targetElement) {
                input.addEventListener('input', function() {
                    const filter = input.value.toLowerCase();
                    let items = config.itemType === 'tr' ? targetElement.getElementsByTagName('tr') : targetElement.options;
                    let visibleCount = 0;

                    for (let i = (config.itemType === 'option' ? 1 : 0); i < items.length; i++) {
                        const item = items[i];
                        const text = item.textContent.toLowerCase();
                        if (text.includes(filter)) {
                            item.style.display = '';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    }

                    if (config.countBadge) {
                        const badge = document.getElementById(config.countBadge);
                        const label = input.getAttribute('data-label') || 'élément(s)';
                        if (badge) badge.textContent = visibleCount + ' ' + label;
                    }
                });
            }
        }
    }

    // --- 2. GESTIONNAIRE AJAX (uniquement pour les formulaires avec data-ajax="true") ---
    function initAjaxForms() {
        document.addEventListener('submit', async function(e) {
            const form = e.target;
            if (form.tagName.toLowerCase() !== 'form' || e.defaultPrevented) return;

            // Ne traiter en AJAX que les formulaires marqués data-ajax="true"
            if (form.getAttribute('data-ajax') !== 'true') return;

            e.preventDefault();
            const loader = document.getElementById('global-loader');
            if (loader) loader.style.display = 'flex';

            try {
                const formData = new FormData(form);
                let url = form.action || window.location.href;
                const method = form.method.toUpperCase() || 'GET';

                const options = {
                    method: method,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                };

                if (method === 'POST') {
                    options.body = formData;
                } else {
                    const params = new URLSearchParams(formData).toString();
                    url += (url.includes('?') ? '&' : '?') + params;
                }

                const response = await fetch(url, options);
                
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    const result = await response.json();
                    if (result.status === 'success') {
                        showGlobalToast(result.message, 'success');
                    } else {
                        showGlobalToast(result.error || 'Erreur inconnue.', 'danger');
                    }
                } else {
                    // Fallback : recharger la page normalement
                    window.location.reload();
                }
            } catch (error) {
                console.error("Erreur AJAX:", error);
                showGlobalToast("Une erreur réseau s'est produite.", "danger");
            } finally {
                const finalLoader = document.getElementById('global-loader');
                if (finalLoader) finalLoader.style.display = 'none';
            }
        });
    }

    // Fonction utilitaire pour les messages toast
    function showGlobalToast(message, type) {
        const container = document.querySelector('.page-content') || document.body;
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} fadeIn`;
        alert.style.marginBottom = '1rem';
        alert.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
        
        container.prepend(alert);
        
        // Auto-suppression après 4s
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    }

    // --- 3. SIDEBAR ---
    function initSidebar() {
        const hamburger = document.getElementById('hamburgerBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        const toggle = () => {
            if (sidebar) sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('show');
        };

        if (hamburger) hamburger.addEventListener('click', toggle);
        if (overlay) overlay.addEventListener('click', toggle);
    }

    // --- 4. NOTIFICATIONS DROPDOWN ---
    function initNotifications() {
        const notifBtn = document.getElementById('notifBtn');
        const notifDropdown = document.getElementById('notifDropdown');

        if (notifBtn && notifDropdown) {
            notifBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                notifDropdown.classList.toggle('show');
            });

            // Fermer si on clique ailleurs
            document.addEventListener('click', function(e) {
                if (!notifDropdown.contains(e.target) && e.target !== notifBtn) {
                    notifDropdown.classList.remove('show');
                }
            });
        }
    }

    // --- INITIALISATION ---
    initLiveSearch();
    initSidebar();
    initAjaxForms();
    initNotifications();

    // Gérer l'historique du navigateur
    window.addEventListener('popstate', () => window.location.reload());
});
