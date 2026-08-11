document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form[data-autosave]').forEach((form) => {
    const key = `healthclick:${form.dataset.autosave}`;
    const saved = JSON.parse(localStorage.getItem(key) || '{}');

    form.querySelectorAll('input, textarea, select').forEach((field) => {
      if (!field.name || field.type === 'hidden' || field.type === 'submit') return;

      if (field.type === 'checkbox' || field.type === 'radio') {
        field.checked = saved[field.name] === field.value;
      } else if (!field.value && saved[field.name]) {
        field.value = saved[field.name];
      }

      field.addEventListener('input', saveDraft);
      field.addEventListener('change', saveDraft);
    });

    const saveDraft = () => {
      const draft = {};
      form.querySelectorAll('input, textarea, select').forEach((field) => {
        if (!field.name || field.type === 'hidden' || field.type === 'submit') return;
        if (field.type === 'checkbox' || field.type === 'radio') {
          if (field.checked) draft[field.name] = field.value;
        } else {
          draft[field.name] = field.value;
        }
      });
      localStorage.setItem(key, JSON.stringify(draft));
    };

    form.addEventListener('submit', () => localStorage.removeItem(key));
  });
});
