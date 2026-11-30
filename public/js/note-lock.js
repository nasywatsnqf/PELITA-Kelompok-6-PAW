document.addEventListener('DOMContentLoaded', () => {
    // Kotak Pin
    const pinDlg = document.getElementById('pinDialog');
    const resetDlg = document.getElementById('resetDialog');

    if (pinDlg && resetDlg) {
    const pinForm = document.getElementById('pinForm');
    const pinHidden = document.getElementById('pinHidden');
    const pinErr = document.getElementById('pinErr');
    const pinTitle = document.getElementById('pinTitle');
    const resetNote = document.getElementById('resetNote');
    const boxes = [...document.querySelectorAll('#pinBoxes input')];

    boxes.forEach((b, i) => {
        b.addEventListener('input', () => {
            b.value = b.value.replace(/\D/g, '').slice(0, 1);
            if (b.value && boxes[i + 1]) boxes[i + 1].focus();
        });
        b.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !b.value && boxes[i - 1]) boxes[i - 1].focus();
        });
        b.addEventListener('paste', (e) => {
            const t = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 4);
            if (!t) return;
            e.preventDefault();
            [...t].forEach((c, k) => { boxes[k].value = c; });
            boxes[Math.min(t.length, 3)].focus();
        });
    });
    pinForm.addEventListener('submit', () => { pinHidden.value = boxes.map((b) => b.value).join(''); });

    document.querySelectorAll('[data-unlock]').forEach((btn) => {
        btn.addEventListener('click', () => {
            pinForm.action = btn.dataset.unlock;
            pinTitle.textContent = btn.dataset.title ? `“${btn.dataset.title}”` : 'Catatan ini dikunci dengan PIN kamu.';
            resetNote.value = btn.dataset.note || '';
            boxes.forEach((b) => { b.value = ''; });
            pinErr.textContent = '';
            pinDlg.showModal();
            boxes[0].focus();
        });
    });

    document.querySelectorAll('dialog [data-close]').forEach((b) => {
        b.addEventListener('click', () => b.closest('dialog').close());
    });
    document.getElementById('forgotBtn').addEventListener('click', () => {
        pinDlg.close();
        resetDlg.showModal();
    });

    if (pinDlg.dataset.open === '1') { pinDlg.showModal(); boxes[0].focus(); }
    if (resetDlg.dataset.open === '1') resetDlg.showModal();
    }

    // Baca selengkapnya 
    document.querySelectorAll('[data-more]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.note');
            const snip = card.querySelector('.snip');
            const full = card.querySelector('.full');
            const opening = full.hidden;
            full.hidden = !opening;
            snip.hidden = opening;
            btn.textContent = opening ? 'Tutup' : 'Baca selengkapnya';
        });
    });

    // Hitung mundur lama catatan terbuka 
    const fmt = (n) => String(Math.floor(n / 60)).padStart(2, '0') + ':' + String(n % 60).padStart(2, '0');
    document.querySelectorAll('[data-countdown]').forEach((el) => {
        let s = parseInt(el.dataset.countdown, 10);
        el.textContent = fmt(s);
        const t = setInterval(() => {
            s -= 1;
            if (s <= 0) { clearInterval(t); location.reload(); return; }
            el.textContent = fmt(s);
        }, 1000);
    });

    // Panel PIN 
    const chk = document.getElementById('lockChk');
    const panel = document.getElementById('pinPanel');
    if (chk && panel) {
        const fields = document.getElementById('pinFields');
        const hint = document.getElementById('pinHint');
        const sync = () => {
            panel.hidden = !chk.checked;
            const mode = (panel.querySelector('input[name=pin_mode]:checked') || {}).value || 'main';
            const hasMain = panel.dataset.hasMain === '1';
            const hasCustom = panel.dataset.hasCustom === '1';
            if (mode === 'main') {
                fields.hidden = hasMain;
                hint.textContent = hasMain
                ? 'Memakai PIN utama kamu.'
                : 'Kamu belum punya PIN utama. Buat sekarang, nanti dipakai untuk semua catatan terkunci.';
            } else {
                fields.hidden = false;
                hint.textContent = hasCustom
                ? 'Kosongkan kalau tetap mau memakai PIN khusus yang sekarang.'
                : 'PIN khusus ini hanya berlaku untuk catatan ini.';
            }
        };
        chk.addEventListener('change', sync);
        panel.addEventListener('change', sync);
        sync();
    }
});