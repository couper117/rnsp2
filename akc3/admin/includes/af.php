  </div><!-- /page-content -->
</div><!-- /main -->
</div><!-- /aw -->

<script>
(function(){
  var sb      = document.getElementById('sb');
  var toggle  = document.getElementById('sbToggle');
  var overlay = document.getElementById('sbOverlay');

  function openSb()  { sb.classList.add('open');  overlay.classList.add('open');  }
  function closeSb() { sb.classList.remove('open'); overlay.classList.remove('open'); }

  if (toggle)  toggle.addEventListener('click', function(){ sb.classList.contains('open') ? closeSb() : openSb(); });
  if (overlay) overlay.addEventListener('click', closeSb);

  // Close on nav link click (mobile)
  document.querySelectorAll('.sb-nav a').forEach(function(a){
    a.addEventListener('click', function(){ if (window.innerWidth <= 768) closeSb(); });
  });

  // Tabs
  document.querySelectorAll('.tab-btn').forEach(function(b){
    b.addEventListener('click', function(){
      var wrap = this.closest('[data-tabs]') || document;
      wrap.querySelectorAll('.tab-btn').forEach(function(x){ x.classList.remove('on'); });
      wrap.querySelectorAll('.tab-pane').forEach(function(x){ x.classList.remove('on'); });
      this.classList.add('on');
      var p = document.getElementById(this.dataset.tab);
      if (p) p.classList.add('on');
    });
  });

  // Rich text editor
  document.querySelectorAll('.rte-btn').forEach(function(b){
    b.addEventListener('click', function(e){
      e.preventDefault();
      document.execCommand(this.dataset.cmd, false, this.dataset.val || null);
    });
  });
  document.querySelectorAll('.rte').forEach(function(ed){
    var hi = ed.dataset.target ? document.getElementById(ed.dataset.target) : null;
    if (hi) {
      if (hi.value) ed.innerHTML = hi.value;
      ed.addEventListener('input', function(){ hi.value = ed.innerHTML; });
    }
    var form = ed.closest('form');
    if (form) form.addEventListener('submit', function(){ if (hi) hi.value = ed.innerHTML; });
  });

  // Confirm dialogs
  document.querySelectorAll('[data-confirm]').forEach(function(el){
    el.addEventListener('click', function(e){
      if (!confirm(this.dataset.confirm || 'Are you sure?')) e.preventDefault();
    });
  });

  // Auto-dismiss alerts
  document.querySelectorAll('.auto-dismiss').forEach(function(a){
    setTimeout(function(){
      a.style.transition = 'opacity .4s';
      a.style.opacity = '0';
      setTimeout(function(){ if (a.parentNode) a.parentNode.removeChild(a); }, 420);
    }, 5000);
  });
  if (typeof lucide !== 'undefined') lucide.createIcons();
})();
</script>
</body>
</html>

