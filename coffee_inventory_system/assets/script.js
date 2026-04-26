function showTab(id, button) {
    document.getElementById('loginBox').classList.add('hidden');
    document.getElementById('registerBox').classList.add('hidden');

    document.getElementById(id).classList.remove('hidden');

    const buttons = document.querySelectorAll('.tab-btn');
    buttons.forEach(btn => btn.classList.remove('active'));

    button.classList.add('active');
}