

function toggleNotice(element) {
    const content = element.nextElementSibling;
    const arrow = element.querySelector('span:last-child');
    if (content.style.display === 'block') {
        content.style.display = 'none';
        arrow.textContent = '▼';
    } else {
        content.style.display = 'block';
        arrow.textContent = '▲';
    }
}