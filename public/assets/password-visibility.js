for (const control of document.querySelectorAll('[data-password-control]')) {
    const input = control.querySelector('input');
    const button = control.querySelector('[data-password-visibility]');

    button.hidden = false;
    button.addEventListener('click', () => {
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
    });
}
