<!-- Footer -->
<script>
    (function () {
        if (window.__sbToggleBound) return;
        window.__sbToggleBound = true; 

        var sb = document.getElementById('accordionSidebar');
        var mq = window.matchMedia('(max-width: 991.98px)');

        function apply() {
            if (mq.matches) {
                var open = document.body.classList.contains('sidebar-open');
                sb.style.setProperty('display', open ? 'flex' : 'none', 'important');
            } else {
                document.body.classList.remove('sidebar-open');
                sb.style.removeProperty('display');
            }
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('#sidebarToggleTop')) return;
            e.preventDefault();
            e.stopImmediatePropagation();
            var open = document.body.classList.toggle('sidebar-open');
            try { sessionStorage.setItem('sbOpen', open ? '1' : '0'); } catch (err) {}
            apply();
        }, true);

        mq.addEventListener('change', apply);
        apply();
    })();
</script>
<script>
    document.addEventListener('pointermove', function (e) {
        var el = e.target.closest('.bb-card, .card');
        if (!el) return;
        var r = el.getBoundingClientRect();
        el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
</script>
</div>
<footer class="sticky-footer app-footer">
    <div class="container-fluid">
        <div class="app-footer__inner">
            <span class="app-footer__text">&copy; <?= date('Y'); ?> <strong>Industri 4.0 Cikande</strong></span>
            <span class="app-footer__dot"></span>
            <span class="app-footer__text">New Seasoning</span>
            <span class="app-footer__version">v1.5</span>
        </div>
    </div>
</footer>
</div>
</div>
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div>
        <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
        <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
            <a class="btn btn-primary" href="login.html">Logout</a>
        </div>
    </div>
</div>
</div>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
<script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js')?>"></script>
<script src="<?= base_url('assets/js/sb-admin-2.min.js')?>"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js" integrity="sha512-LsnSViqQyaXpD4mBBdRYeP6sRwJiJveh2ZIbW41EBrNmKxgr/LFZIiWT6yr+nycvhvauz8c2nYMhrP80YhG7Cw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.39.0/js/tempusdominus-bootstrap-4.min.js" integrity="sha512-k6/Bkb8Fxf/c1Tkyl39yJwcOZ1P4cRrJu77p83zJjN2Z55prbFHxPs9vN7q3l3+tSMGPDdoH51AEU8Vgo1cgAA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js" integrity="sha512-Ixzuzfxv1EqafeQlTCufWfaC6ful6WFqIz4G+dWvK0beHw0NVJwvCKSgafpy5gwNqKmgUfIBraVwkKI+Cz0SEQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?= base_url('assets/js/script.js');?>"></script>
<script src="<?= base_url('assets/js/demo/datatables-demo.js')?>"></script>
</body>
</html>