const filters = document.querySelectorAll('[data-filter]');
const projects = document.querySelectorAll('[data-category]');
const dialog = document.querySelector('#project-view');

for (const filter of filters) {
  filter.addEventListener('click', () => {
    for (const button of filters) {
      button.setAttribute('aria-pressed', String(button === filter));
    }
    for (const project of projects) {
      project.hidden = filter.dataset.filter !== 'all' && project.dataset.category !== filter.dataset.filter;
    }
  });
}

for (const project of projects) {
  project.addEventListener('click', () => {
    const thumbnail = project.querySelector('img');
    const fullImage = dialog.querySelector('img');
    fullImage.src = thumbnail.src;
    fullImage.alt = thumbnail.alt;
    dialog.querySelector('h2').textContent = project.querySelector('span').firstChild.textContent.trim();
    dialog.showModal();
  });
}

const form = document.querySelector('#quote-form');
for (const link of document.querySelectorAll('[data-service]')) {
  link.addEventListener('click', () => {
    form.elements.service.value = link.dataset.service;
  });
}

form.addEventListener('submit', (event) => {
  event.preventDefault();
  const data = new FormData(form);
  const message = ['Hi Kenny, I’d like to request a quote.'];
  for (const [name, label] of [['service', 'Project'], ['city', 'City'], ['details', 'Details']]) {
    const value = data.get(name).trim();
    if (value) message.push(label + ': ' + value);
  }
  window.location.href = 'sms:+16478289899?body=' + encodeURIComponent(message.join('\n'));
});
