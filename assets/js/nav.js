(function () {
  var nav       = document.querySelector('.mcmo-nav');
  var burger    = document.getElementById('mcmoBurger');
  var ul        = document.getElementById('mcmoUl');
  var ddLinks   = document.querySelectorAll('.mcmo-dd > a');

  // Scroll shrink
  if (nav) {
    window.addEventListener('scroll', function () {
      nav.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });
  }

  // Hamburger toggle
  if (burger && ul) {
    burger.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = ul.classList.toggle('open');
      burger.setAttribute('aria-expanded', open);
    });
    document.addEventListener('click', function (e) {
      if (nav && !nav.contains(e.target)) ul.classList.remove('open');
    });
  }

  // Mobile dropdown expand
  ddLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (window.innerWidth <= 960) {
        e.preventDefault();
        link.parentElement.classList.toggle('open');
      }
    });
  });

  // Active link
  var path = window.location.pathname;
  document.querySelectorAll('.mcmo-nav-ul a').forEach(function (a) {
    try {
      var ap = new URL(a.href, location.origin).pathname;
      if (ap !== '/' && path.indexOf(ap) === 0) a.classList.add('active');
    } catch (x) {}
  });

  // Count-up animation for stat numbers
  function countUp(el) {
    var target = parseFloat(el.dataset.target) || 0;
    var suffix = el.dataset.suffix || '';
    var duration = 1400;
    var start = null;
    function step(ts) {
      if (!start) start = ts;
      var progress = Math.min((ts - start) / duration, 1);
      var ease = 1 - Math.pow(1 - progress, 3);
      var val = target * ease;
      el.textContent = (Number.isInteger(target) ? Math.round(val) : val.toFixed(1)) + suffix;
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  // Intersection observer for count-up and fade-in
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      var el = entry.target;
      if (el.classList.contains('mcmo-stat-num') && el.dataset.target) {
        countUp(el);
      }
      el.classList.add('mcmo-visible');
      io.unobserve(el);
    });
  }, { threshold: 0.25 });

  document.querySelectorAll('.mcmo-stat-num[data-target], .mcmo-animate').forEach(function (el) {
    io.observe(el);
  });
})();
