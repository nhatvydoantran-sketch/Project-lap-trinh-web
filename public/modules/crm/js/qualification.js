// Trang Đánh giá lead: báo mục còn thiếu và đổi nhãn ô lý do. Máy chủ vẫn phải kiểm tra lại khi lưu.
(() => {
    const form = document.getElementById('qualification-form');
    if (!form) return;

    const missing = document.getElementById('qualification-missing');
    const reasonLabel = document.getElementById('reason-label');

    function refresh() {
        const names = [...form.querySelectorAll('[data-required]')]
            .filter((field) => !field.value.trim())
            .map((field) => field.dataset.required);

        missing.hidden = false;
        missing.classList.toggle('opp-alert-ok', names.length === 0);
        missing.textContent = names.length
            ? 'Còn thiếu: ' + names.join(', ') + '.'
            : 'Đã đủ thông tin để quyết định.';

        reasonLabel.textContent = form.elements.decision.value === 'rejected'
            ? 'Lý do loại (bắt buộc)'
            : 'Căn cứ của bạn';
    }

    form.addEventListener('input', refresh);
    form.addEventListener('change', refresh);
    refresh();
})();
