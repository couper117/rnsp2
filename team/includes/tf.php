</main>
<script>
var TM2={KEY:'rnsp-theme',apply:function(t){document.documentElement.classList.toggle('dark',t==='dark');localStorage.setItem(this.KEY,t);var b=document.getElementById('themeBtn');if(b)b.innerHTML=(t==='dark')?'<i data-lucide="sun" class="w-4 h-4 inline"></i>':'<i data-lucide="moon" class="w-4 h-4 inline"></i>';},toggle:function(){this.apply(document.documentElement.classList.contains('dark')?'light':'dark');}};
var _s2=localStorage.getItem('rnsp-theme'),_p2=window.matchMedia('(prefers-color-scheme:dark)').matches;
TM2.apply(_s2||(_p2?'dark':'light'));
var _tb2=document.getElementById('themeBtn');
if(_tb2) _tb2.addEventListener('click',function(){TM2.toggle();});
document.addEventListener('click',function(e){var sb=document.getElementById('teamSidebar'),btn=document.getElementById('mobToggle');if(sb&&sb.classList.contains('open')&&btn&&!sb.contains(e.target)&&!btn.contains(e.target))sb.classList.remove('open');});
document.querySelectorAll('[data-confirm]').forEach(function(el){el.addEventListener('click',function(e){if(!confirm(el.getAttribute('data-confirm')||'Are you sure?'))e.preventDefault();});});
document.querySelectorAll('.alert[data-auto-dismiss]').forEach(function(el){var d=parseInt(el.getAttribute('data-auto-dismiss')||'3500',10);setTimeout(function(){el.style.opacity='0';setTimeout(function(){if(el.parentNode)el.parentNode.removeChild(el);},400);},d);});
/* Show mobile toggle on small screens */
(function(){var btn=document.getElementById('mobToggle');if(btn&&window.innerWidth<=768)btn.style.display='block';window.addEventListener('resize',function(){if(btn)btn.style.display=window.innerWidth<=768?'block':'none';});})();
if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
</body></html>
