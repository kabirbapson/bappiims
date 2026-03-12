document.addEventListener('DOMContentLoaded', function () {
  const overlay = document.getElementById('overlay');

  const openModal = function (id) {
    const modal = document.getElementById(id);
    if (!modal || !overlay) {
      return;
    }
    modal.classList.remove('hidden');
    overlay.classList.remove('hidden');
  };

  const closeModals = function () {
    document.querySelectorAll('.modal').forEach(function (modal) {
      modal.classList.add('hidden');
    });
    if (overlay) {
      overlay.classList.add('hidden');
    }
  };

  document.querySelectorAll('[data-open-modal]').forEach(function (button) {
    button.addEventListener('click', function () {
      openModal(button.getAttribute('data-open-modal'));
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach(function (button) {
    button.addEventListener('click', closeModals);
  });

  if (overlay) {
    overlay.addEventListener('click', closeModals);
  }
});
