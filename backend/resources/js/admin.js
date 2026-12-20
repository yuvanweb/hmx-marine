/*
 * HMX admin interactions — progressive enhancement only; every form also works without JS.
 *  - drag & drop / multi-file photo uploads with progress
 *  - drag-to-reorder galleries
 *  - confirm dialogs for destructive actions
 *  - repeatable form rows (scope / specs)
 *  - WhatsApp template picker on the RFQ detail screen
 */

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function initDropzones() {
    document.querySelectorAll('[data-uploader]').forEach((form) => {
        const zone = form.querySelector('[data-dropzone]');
        const input = form.querySelector('input[type="file"]');
        const status = form.querySelector('[data-upload-status]');
        if (!zone || !input) return;

        const setStatus = (text, isError = false) => {
            if (!status) return;
            status.textContent = text;
            status.classList.toggle('text-alert', isError);
        };

        const upload = (files) => {
            if (!files.length) return;
            const data = new FormData(form);
            data.delete('files[]');
            [...files].forEach((f) => data.append('files[]', f));

            const xhr = new XMLHttpRequest();
            xhr.open('POST', form.action);
            xhr.setRequestHeader('X-CSRF-TOKEN', csrf());
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) setStatus(`Uploading… ${Math.round((e.loaded / e.total) * 100)}%`);
            });
            xhr.addEventListener('load', () => {
                let body = {};
                try { body = JSON.parse(xhr.responseText); } catch { /* non-JSON */ }
                if (xhr.status >= 200 && xhr.status < 300) {
                    setStatus(body.message ?? 'Uploaded.');
                    if (body.errors?.length) setStatus(`${body.message} ${body.errors.join(' ')}`, true);
                    window.setTimeout(() => window.location.reload(), body.errors?.length ? 2500 : 400);
                } else {
                    const errs = body.errors ? (Array.isArray(body.errors) ? body.errors : Object.values(body.errors).flat()) : [];
                    setStatus(errs.join(' ') || body.message || `Upload failed (${xhr.status}).`, true);
                }
            });
            xhr.addEventListener('error', () => setStatus('Network error — upload not completed.', true));
            setStatus('Uploading…');
            xhr.send(data);
        };

        zone.addEventListener('click', () => input.click());
        zone.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
        });
        input.addEventListener('change', () => upload(input.files));
        ['dragenter', 'dragover'].forEach((t) => zone.addEventListener(t, (e) => { e.preventDefault(); zone.classList.add('is-over'); }));
        ['dragleave', 'drop'].forEach((t) => zone.addEventListener(t, (e) => { e.preventDefault(); zone.classList.remove('is-over'); }));
        zone.addEventListener('drop', (e) => upload(e.dataTransfer?.files ?? []));

        // JS handles submission: show the drop zone, hide the plain file input and submit button.
        zone.classList.remove('hidden');
        input.classList.add('sr-only');
        input.setAttribute('tabindex', '-1');
        form.querySelector('[data-nojs-submit]')?.classList.add('hidden');
    });
}

function initSortable() {
    document.querySelectorAll('[data-sortable]').forEach((list) => {
        let dragged = null;
        const save = async () => {
            const ids = [...list.querySelectorAll('[data-media-id]')].map((el) => Number(el.dataset.mediaId));
            const res = await fetch(list.dataset.reorderUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
                body: JSON.stringify({ owner_type: list.dataset.ownerType, owner_id: Number(list.dataset.ownerId), ids }),
            });
            const note = list.parentElement?.querySelector('[data-sort-status]');
            if (note) note.textContent = res.ok ? 'Order saved.' : 'Could not save order.';
        };

        list.querySelectorAll('[data-media-id]').forEach((item) => {
            item.setAttribute('draggable', 'true');
            item.addEventListener('dragstart', () => { dragged = item; item.classList.add('opacity-40'); });
            item.addEventListener('dragend', () => { item.classList.remove('opacity-40'); dragged = null; save(); });
            item.addEventListener('dragover', (e) => {
                e.preventDefault();
                if (!dragged || dragged === item) return;
                const rect = item.getBoundingClientRect();
                const after = e.clientX > rect.left + rect.width / 2 || e.clientY > rect.top + rect.height * 0.75;
                item.parentNode.insertBefore(dragged, after ? item.nextSibling : item);
            });
        });
    });
}

function initConfirms() {
    document.addEventListener('submit', (e) => {
        const msg = e.target.closest('form[data-confirm]')?.dataset.confirm;
        if (msg && !window.confirm(msg)) e.preventDefault();
    });
}

function initRepeaters() {
    document.querySelectorAll('[data-repeater]').forEach((wrap) => {
        const tpl = wrap.querySelector('template');
        const rows = wrap.querySelector('[data-rows]');
        wrap.querySelector('[data-add-row]')?.addEventListener('click', () => {
            const index = rows.children.length + Date.now();
            rows.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__INDEX__', String(index)));
        });
        rows.addEventListener('click', (e) => {
            if (e.target.closest('[data-remove-row]')) e.target.closest('[data-row]')?.remove();
        });
    });
}

function initWhatsAppPicker() {
    const select = document.querySelector('[data-wa-template]');
    if (!select) return;
    const preview = document.querySelector('[data-wa-preview]');
    const link = document.querySelector('[data-wa-link]');
    const update = () => {
        const opt = select.selectedOptions[0];
        if (preview) preview.textContent = opt.dataset.message ?? '';
        if (link) link.href = opt.dataset.href ?? '#';
    };
    select.addEventListener('change', update);
    update();
}

function initCharCounters() {
    document.querySelectorAll('[data-maxcount]').forEach((field) => {
        const out = document.querySelector(`[data-count-for="${field.id}"]`);
        if (!out) return;
        const max = Number(field.dataset.maxcount);
        const update = () => {
            out.textContent = `${field.value.length}/${max}`;
            out.classList.toggle('text-alert', field.value.length > max);
        };
        field.addEventListener('input', update);
        update();
    });
}

function initColorPickers() {
    document.querySelectorAll('[data-color-picker]').forEach((wrap) => {
        const colorInput = wrap.querySelector('input[type="color"]');
        const hexInput = wrap.querySelector('[data-hex-mirror]');
        const preview = wrap.querySelector('[data-color-preview]');
        if (!colorInput || !hexInput) return;

        const apply = (hex) => {
            if (preview) preview.style.background = hex;
            if (colorInput.value !== hex) colorInput.value = hex;
            if (hexInput.value !== hex) hexInput.value = hex.toUpperCase();
        };

        // Native picker → sync text + preview
        colorInput.addEventListener('input', () => apply(colorInput.value));

        // Manual hex typing → sync picker + preview when value is a valid 6-char hex
        hexInput.addEventListener('input', () => {
            let val = hexInput.value.trim();
            if (!val.startsWith('#')) val = '#' + val;
            if (/^#[0-9A-Fa-f]{6}$/.test(val)) apply(val.toLowerCase());
        });

        // Uppercase display on initial load
        hexInput.value = hexInput.value.toUpperCase();
    });
}

function initRichEditors() {
    document.querySelectorAll('textarea[data-rich-editor]').forEach((textarea) => {
        const wrap = document.createElement('div');
        wrap.className = 'rte-wrap';

        const toolbar = document.createElement('div');
        toolbar.className = 'rte-toolbar';
        toolbar.setAttribute('role', 'toolbar');
        toolbar.setAttribute('aria-label', 'Text formatting');

        const editor = document.createElement('div');
        editor.className = 'rte-surface';
        editor.contentEditable = 'true';
        editor.innerHTML = textarea.value || '<p><br></p>';

        let sourceMode = false;

        const syncToTextarea = () => {
            if (!sourceMode) {
                textarea.value = editor.innerHTML;
            }
        };

        const exec = (cmd, val = null) => {
            editor.focus();
            document.execCommand(cmd, false, val);
            syncToTextarea();
        };

        const buttons = [
            { label: 'H2', title: 'Heading 2', run: () => exec('formatBlock', 'h2') },
            { label: 'H3', title: 'Heading 3', run: () => exec('formatBlock', 'h3') },
            { label: 'P', title: 'Paragraph', run: () => exec('formatBlock', 'p') },
            { label: 'B', title: 'Bold', run: () => exec('bold') },
            { label: 'I', title: 'Italic', run: () => exec('italic') },
            { label: '• List', title: 'Bullet list', run: () => exec('insertUnorderedList') },
            { label: '1. List', title: 'Numbered list', run: () => exec('insertOrderedList') },
            { label: 'Quote', title: 'Blockquote', run: () => exec('formatBlock', 'blockquote') },
            {
                label: 'Link',
                title: 'Insert link',
                run: () => {
                    const url = window.prompt('Enter URL (https://...):', 'https://');
                    if (url && /^https?:\/\//i.test(url.trim())) {
                        exec('createLink', url.trim());
                    }
                },
            },
            { label: 'Clear', title: 'Remove formatting', run: () => exec('removeFormat') },
        ];

        buttons.forEach((b) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'rte-btn';
            btn.textContent = b.label;
            btn.title = b.title;
            btn.addEventListener('click', b.run);
            toolbar.appendChild(btn);
        });

        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'rte-btn rte-btn-source';
        toggleBtn.textContent = 'HTML';
        toggleBtn.title = 'Toggle HTML source';
        toggleBtn.addEventListener('click', () => {
            sourceMode = !sourceMode;
            toggleBtn.classList.toggle('is-active', sourceMode);
            if (sourceMode) {
                textarea.value = editor.innerHTML;
                editor.classList.add('hidden');
                textarea.classList.remove('hidden');
            } else {
                editor.innerHTML = textarea.value || '<p><br></p>';
                textarea.classList.add('hidden');
                editor.classList.remove('hidden');
            }
        });
        toolbar.appendChild(toggleBtn);

        editor.addEventListener('input', syncToTextarea);
        textarea.closest('form')?.addEventListener('submit', syncToTextarea);

        textarea.parentNode.insertBefore(wrap, textarea);
        wrap.appendChild(toolbar);
        wrap.appendChild(editor);
        wrap.appendChild(textarea);
        textarea.classList.add('hidden', 'rte-source');
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initDropzones();
    initSortable();
    initConfirms();
    initRepeaters();
    initWhatsAppPicker();
    initCharCounters();
    initColorPickers();
    initRichEditors();
});
