const elSearchInput = document.querySelector('.search-input');
const elMenuBtn = document.querySelector('.btn-menu');
const elMenu = document.querySelector('.navbar');
const elModal = document.querySelector('.layer');
const elCancelModal = document.querySelector('.hide-modal-btn');
const elMenuMask = document.querySelector('.menu-mask');


if (elMenuBtn && elMenu && elMenuMask) {
  elMenuBtn.addEventListener('click', () => {
    elMenuBtn.classList.toggle('menu-btn--active');
    document.querySelector('body').classList.toggle('open-menu');
    elMenuMask.classList.toggle('menu-mask--active');
  });

  elMenuMask.addEventListener('click', evt => {
    if (!evt.target.matches('.navbar')) {
      elMenuBtn.classList.toggle('menu-btn--active');
      document.querySelector('body').classList.toggle('open-menu');
      elMenuMask.classList.toggle('menu-mask--active');
    }
  });
}

if (elCancelModal && elModal) {
  elCancelModal.addEventListener('click', () => {
    elModal.classList.toggle('modal--hide');
  });
}

const siteSummaryUrl = document.body.dataset.siteSummaryUrl;
if (siteSummaryUrl) {
  fetch(siteSummaryUrl, { headers: { Accept: 'application/json' } })
    .then(response => {
      if (!response.ok) throw new Error('Site summary API request failed');
      return response.json();
    })
    .then(data => {
      Object.entries(data.statistics || {}).forEach(([key, value]) => {
        const stat = document.querySelector(`[data-api-stat="${key}"]`);
        if (stat) stat.textContent = new Intl.NumberFormat().format(value);
      });

      const navigation = document.querySelector('[data-api-navigation]');
      if (navigation && Array.isArray(data.navigation)) {
        const currentPath = window.location.pathname.replace(/\/$/, '') || '/';
        const items = data.navigation.map(item => {
          const listItem = document.createElement('li');
          listItem.className = 'menu__item';
          const itemPath = new URL(item.url, window.location.origin).pathname.replace(/\/$/, '') || '/';
          if (itemPath === currentPath || (item.type === 'category' && window.location.search.includes(`category=${encodeURIComponent(item.slug)}`))) {
            listItem.classList.add('menu__item--active');
          }

          const link = document.createElement('a');
          link.href = item.url;
          link.textContent = item.label;
          listItem.append(link);
          return listItem;
        });
        navigation.replaceChildren(...items);
      }
    })
    .catch(error => console.error(error));
}

document.querySelectorAll('[data-ad-slideshow]').forEach(slideshow => {
  const slides = [...slideshow.querySelectorAll('[data-ad-slide]')];
  const dots = [...slideshow.querySelectorAll('[data-ad-dot]')];
  if (slides.length < 2) return;

  let current = 0;
  let timer;
  const show = index => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => {
      const active = i === current;
      slide.classList.toggle('is-active', active);
      slide.setAttribute('aria-hidden', String(!active));
    });
    dots.forEach((dot, i) => {
      const active = i === current;
      dot.classList.toggle('is-active', active);
      dot.setAttribute('aria-current', String(active));
    });
  };
  const start = () => {
    window.clearInterval(timer);
    timer = window.setInterval(() => show(current + 1), 5000);
  };

  slideshow.querySelector('[data-ad-prev]')?.addEventListener('click', () => { show(current - 1); start(); });
  slideshow.querySelector('[data-ad-next]')?.addEventListener('click', () => { show(current + 1); start(); });
  dots.forEach(dot => dot.addEventListener('click', () => { show(Number(dot.dataset.adDot)); start(); }));
  slideshow.addEventListener('mouseenter', () => window.clearInterval(timer));
  slideshow.addEventListener('mouseleave', start);
  slideshow.addEventListener('focusin', () => window.clearInterval(timer));
  slideshow.addEventListener('focusout', evt => {
    if (!slideshow.contains(evt.relatedTarget)) start();
  });
  start();
});
