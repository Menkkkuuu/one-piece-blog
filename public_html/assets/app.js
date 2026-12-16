const slides = Array.from(document.querySelectorAll('.slide'));
const dots = Array.from(document.querySelectorAll('.dots button'));
let current = 0;
function selectSlide(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => { slide.hidden = i !== current; });
    dots.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === current)));
}
dots.forEach((dot, i) => dot.addEventListener('click', () => selectSlide(i)));
document.querySelectorAll('.hero [data-step]').forEach(button => {
    button.addEventListener('click', () => selectSlide(current + Number(button.dataset.step)));
});

const dialog = document.querySelector('dialog');
if (dialog) {
    const pictures = Array.from(document.querySelectorAll('.gallery img'));
    let selected = 0;
    function openImage(index) {
        selected = (index + pictures.length) % pictures.length;
        const image = dialog.querySelector('img');
        image.src = pictures[selected].src;
        image.alt = pictures[selected].alt;
        dialog.querySelector('span').textContent = (selected + 1) + ' / ' + pictures.length;
        if (!dialog.open) dialog.showModal();
    }
    pictures.forEach((image, i) => image.parentElement.addEventListener('click', () => openImage(i)));
    dialog.querySelector('.close').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
    dialog.querySelectorAll('[data-step]').forEach(button => {
        button.addEventListener('click', () => openImage(selected + Number(button.dataset.step)));
    });
    dialog.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight') openImage(selected + 1);
        if (e.key === 'ArrowLeft') openImage(selected - 1);
    });
}
document.querySelectorAll('input[type=file]').forEach(input => {
    input.addEventListener('change', () => {
        const container = input.closest('label').nextElementSibling;
        container.querySelectorAll('img').forEach(image => URL.revokeObjectURL(image.src));
        container.replaceChildren();
        for (const file of input.files) {
            const image = new Image();
            image.src = URL.createObjectURL(file);
            image.alt = file.name;
            image.className = 'thumb';
            container.append(image);
        }
    });
});
document.querySelectorAll('form.delete').forEach(form => form.addEventListener('submit', event => {
    if (!confirm('Удалить статью и её изображения?')) event.preventDefault();
}));
