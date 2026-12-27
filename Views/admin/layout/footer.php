        </main>
    </div>

    <!-- Overlay para o menu mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-20 hidden md:hidden"></div>

    <!-- Modal de Confirmação Acessível (Tema Claro / Escuro) -->
    <div id="cm1-confirm-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 app-modal-backdrop"
         role="dialog"
         aria-modal="true"
         aria-labelledby="cm1-confirm-title">
        <div class="app-modal-panel rounded-xl max-w-md w-full p-6">
            <h2 id="cm1-confirm-title" class="text-lg font-bold app-text-primary mb-2">Confirmar exclusão</h2>
            <p id="cm1-confirm-message" class="text-sm app-text-secondary mb-6">Tem certeza que deseja excluir este item?</p>
            <div class="flex justify-end gap-3">
                <button type="button" id="cm1-confirm-cancel" class="app-btn-secondary px-4 py-2 rounded-md text-sm font-medium">
                    Cancelar
                </button>
                <a id="cm1-confirm-proceed" href="#" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-semibold transition">
                    Confirmar
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var sidebar = document.getElementById('sidebar');
            var openBtn = document.getElementById('open-sidebar');
            var closeBtn = document.getElementById('close-sidebar');
            var overlay = document.getElementById('sidebar-overlay');

            function toggleSidebar() {
                if (!sidebar || !overlay) return;
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }

            if (openBtn) openBtn.addEventListener('click', toggleSidebar);
            if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
            if (overlay) overlay.addEventListener('click', toggleSidebar);

            // Modal acessível para confirmações de exclusão
            var modal = document.getElementById('cm1-confirm-modal');
            var msgEl = document.getElementById('cm1-confirm-message');
            var cancelBtn = document.getElementById('cm1-confirm-cancel');
            var proceedLink = document.getElementById('cm1-confirm-proceed');

            function closeModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.querySelectorAll('[data-confirm-message]').forEach(function (trigger) {
                trigger.addEventListener('click', function (event) {
                    if (!modal || !proceedLink || !msgEl) return;
                    event.preventDefault();
                    msgEl.textContent = trigger.getAttribute('data-confirm-message') || 'Tem certeza que deseja continuar?';
                    proceedLink.setAttribute('href', trigger.getAttribute('href') || '#');
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    if (cancelBtn) cancelBtn.focus();
                });
            });

            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) closeModal();
                });
            }
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>
