</main>
<script>
/* ── Theme toggle ── */
var TM = {
  KEY: 'rnsp-theme',
  apply: function(t) {
    document.documentElement.classList.toggle('dark', t === 'dark');
    localStorage.setItem(this.KEY, t);
    var btn = document.getElementById('themeBtn');
    if (btn) btn.innerHTML = (t === 'dark') ? '<i data-lucide="sun" class="w-4 h-4 inline"></i>' : '<i data-lucide="moon" class="w-4 h-4 inline"></i>';
  },
  toggle: function() {
    this.apply(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
  }
};
var _s = localStorage.getItem('rnsp-theme');
var _p = window.matchMedia('(prefers-color-scheme:dark)').matches;
TM.apply(_s || (_p ? 'dark' : 'light'));
var _tb = document.getElementById('themeBtn');
if (_tb) _tb.addEventListener('click', function(){ TM.toggle(); });

/* ── Sidebar close on outside click ── */
document.addEventListener('click', function(e) {
  var sb  = document.getElementById('adminSidebar');
  var btn = document.getElementById('sideToggle');
  if (sb && sb.classList.contains('open') && btn && !sb.contains(e.target) && !btn.contains(e.target)) {
    sb.classList.remove('open');
  }
});

/* ── Confirm dialogs ── */
document.querySelectorAll('[data-confirm]').forEach(function(el) {
  el.addEventListener('click', function(e) {
    if (!confirm(el.getAttribute('data-confirm') || 'Are you sure?')) {
      e.preventDefault();
    }
  });
});

/* ── Auto-dismiss alerts ── */
document.querySelectorAll('.alert[data-auto-dismiss]').forEach(function(el) {
  var delay = parseInt(el.getAttribute('data-auto-dismiss') || '3500', 10);
  setTimeout(function() {
    el.style.transition = 'opacity .4s';
    el.style.opacity = '0';
    setTimeout(function() { if (el.parentNode) el.parentNode.removeChild(el); }, 400);
  }, delay);
});

/* ── RTE Editor ── */
var rteArea   = document.getElementById('rteArea');
var rteHidden = document.getElementById('rteHidden');
if (rteArea && rteHidden) {
  rteArea.addEventListener('input', function() { rteHidden.value = rteArea.innerHTML; });
  document.querySelectorAll('[data-cmd]').forEach(function(btn) {
    btn.addEventListener('mousedown', function(e) {
      e.preventDefault();
      document.execCommand(btn.getAttribute('data-cmd'), false, btn.getAttribute('data-val') || null);
      rteArea.focus();
      rteHidden.value = rteArea.innerHTML;
    });
  });
}

/* ── Table search ── */
document.querySelectorAll('[data-search]').forEach(function(input) {
  var tblId = input.getAttribute('data-search');
  var tbl   = document.getElementById(tblId);
  if (!tbl) return;
  input.addEventListener('input', function() {
    var q = input.value.toLowerCase();
    tbl.querySelectorAll('tbody tr').forEach(function(row) {
      row.style.display = row.textContent.toLowerCase().indexOf(q) >= 0 ? '' : 'none';
    });
  });
});
</script>
<?php if (!empty($extra_js)) echo $extra_js; ?>
</body>
</html>
