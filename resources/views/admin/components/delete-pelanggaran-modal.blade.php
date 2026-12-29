<style>
    .dp-modal .modal-dialog {
        max-width: 540px;
    }

    .dp-modal .modal-content {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
        background: #ffffff;
    }

    .dp-modal .modal-header {
        padding: 22px 26px;
        border-bottom: 1px solid #e5e9f2;
        align-items: center;
        gap: 12px;
    }

    .dp-modal-head-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .dp-head-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .dp-modal-title {
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
        line-height: 1.3;
    }

    .dp-modal-subtitle {
        font-size: 13px;
        color: #6b7280;
        margin: 4px 0 0;
    }

    .dp-modal-close {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 8px;
        border: 0;
        background: #f3f4f6;
        color: #6b7280;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .dp-modal-close:hover {
        background: #e5e7eb;
        color: #1f2937;
    }

    .dp-modal .modal-body {
        padding: 22px 26px;
    }

    .dp-confirm-text {
        font-size: 13.5px;
        color: #374151;
        line-height: 1.55;
        margin: 0 0 16px;
    }

    .dp-detail-section {
        border: 1px solid #e5e9f2;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 14px;
        background: #ffffff;
    }

    .dp-detail-head {
        padding: 12px 16px;
        background: #fafbfd;
        border-bottom: 1px solid #eef1f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .dp-detail-name {
        font-size: 13.5px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
        word-break: break-word;
    }

    .dp-detail-body {
        padding: 14px 16px;
    }

    .dp-detail-desc {
        font-size: 13.5px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 12px;
        word-break: break-word;
    }

    .dp-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .dp-meta-label {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 3px;
    }

    .dp-meta-value {
        font-size: 13.5px;
        font-weight: 600;
        color: #1f2937;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .dp-meta-value i {
        color: #6b7280;
        font-size: 14px;
        font-weight: 400;
    }

    .dp-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 82px;
        height: 28px;
        padding: 0 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 500;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .dp-badge-ringan {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
    }

    .dp-badge-sedang {
        background: #fff6db;
        border: 1px solid #fde68a;
        color: #b45309;
    }

    .dp-badge-berat {
        background: #fdecec;
        border: 1px solid #fecaca;
        color: #dc2626;
    }

    .dp-warning-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 9px;
        padding: 12px 14px;
        font-size: 13px;
        color: #991b1b;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        line-height: 1.5;
    }

    .dp-warning-box i {
        font-size: 16px;
        color: #dc2626;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .dp-modal .modal-footer {
        background: #f9fafb;
        border-top: 1px solid #e5e9f2;
        padding: 16px 26px;
        gap: 10px;
    }

    .btn-dp-cancel {
        height: 42px;
        padding: 0 20px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #d1d5db;
        color: #374151;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-dp-cancel:hover {
        background: #f3f4f6;
        color: #1f2937;
    }

    .btn-dp-delete {
        height: 42px;
        padding: 0 22px;
        border-radius: 9px;
        background: #dc2626;
        border: 1px solid #dc2626;
        color: #ffffff;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .btn-dp-delete:hover {
        background: #b91c1c;
        border-color: #b91c1c;
        color: #ffffff;
    }

    .btn-dp-delete:disabled {
        opacity: 0.72;
        cursor: not-allowed;
    }

    @media (max-width: 576px) {
        .dp-modal .modal-header,
        .dp-modal .modal-body,
        .dp-modal .modal-footer {
            padding-left: 18px;
            padding-right: 18px;
        }

        .dp-meta-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="modal fade dp-modal" id="modal-delete-pelanggaran" tabindex="-1"
    aria-labelledby="dpModalTitle" aria-describedby="dpModalDesc" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="dp-modal-head-left">
                    <div class="dp-head-icon" aria-hidden="true">
                        <i class="ri-delete-bin-line"></i>
                    </div>
                    <div>
                        <h5 class="dp-modal-title" id="dpModalTitle">Hapus Data Pelanggaran</h5>
                        <p class="dp-modal-subtitle" id="dpModalSubtitle">Konfirmasi penghapusan data pelanggaran</p>
                    </div>
                </div>
                <button type="button" class="dp-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="ri-close-line"></i>
                </button>
            </div>

            <form id="form-delete-pelanggaran" method="POST">
                @method('DELETE')
                @csrf

                <div class="modal-body">
                    <p class="dp-confirm-text" id="dpModalDesc">
                        Apakah Anda yakin ingin menghapus data pelanggaran berikut?
                    </p>

                    <div class="dp-detail-section d-none" id="dp-delete-summary">
                        <div class="dp-detail-head">
                            <h6 class="dp-detail-name" id="dp-delete-name">-</h6>
                            <span class="dp-badge d-none" id="dp-delete-badge"></span>
                        </div>
                        <div class="dp-detail-body" id="dp-delete-body">
                            <div class="dp-detail-desc d-none" id="dp-delete-detail"></div>
                            <div class="dp-meta-grid d-none" id="dp-delete-meta"></div>
                        </div>
                    </div>

                    <div class="dp-warning-box">
                        <i class="ri-error-warning-line"></i>
                        <span id="dpModalWarning">Data yang sudah dihapus tidak dapat dikembalikan lagi.</span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-dp-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-dp-delete" id="dp-delete-submit">
                        <i class="ri-delete-bin-line"></i>
                        <span>Hapus Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const modalEl = document.getElementById('modal-delete-pelanggaran');
        const formEl = document.getElementById('form-delete-pelanggaran');
        const titleEl = document.getElementById('dpModalTitle');
        const subtitleEl = document.getElementById('dpModalSubtitle');
        const descEl = document.getElementById('dpModalDesc');
        const warningEl = document.getElementById('dpModalWarning');
        const summaryEl = document.getElementById('dp-delete-summary');
        const summaryBodyEl = document.getElementById('dp-delete-body');
        const nameEl = document.getElementById('dp-delete-name');
        const badgeEl = document.getElementById('dp-delete-badge');
        const detailEl = document.getElementById('dp-delete-detail');
        const metaEl = document.getElementById('dp-delete-meta');
        const submitBtn = document.getElementById('dp-delete-submit');

        if (!modalEl || !formEl) return;

        function resetSubmitButton() {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="ri-delete-bin-line"></i><span>Hapus Data</span>';
        }

        formEl.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Menghapus...</span>';
        });

        modalEl.addEventListener('hidden.bs.modal', resetSubmitButton);

        window.openDeletePelanggaranModal = function (options) {
            const opts = options || {};
            formEl.action = opts.url || '#';
            titleEl.textContent = opts.title || 'Hapus Data Pelanggaran';
            subtitleEl.textContent = opts.subtitle || 'Konfirmasi penghapusan data pelanggaran';
            descEl.textContent = opts.confirmText || 'Apakah Anda yakin ingin menghapus data pelanggaran berikut?';
            warningEl.textContent = opts.description || 'Data yang sudah dihapus tidak dapat dikembalikan lagi.';
            resetSubmitButton();

            const hasSummary = Boolean(opts.name || opts.detail || (opts.meta && opts.meta.length));
            summaryEl.classList.toggle('d-none', !hasSummary);

            if (hasSummary) {
                nameEl.textContent = opts.name || '-';

                badgeEl.className = 'dp-badge d-none';
                if (opts.badge) {
                    const badgeClass = opts.badge === 'Ringan'
                        ? 'dp-badge-ringan'
                        : (opts.badge === 'Sedang' ? 'dp-badge-sedang' : 'dp-badge-berat');
                    badgeEl.className = 'dp-badge ' + badgeClass;
                    badgeEl.textContent = opts.badge;
                }

                const hasDetail = Boolean(opts.detail);
                if (hasDetail) {
                    detailEl.textContent = opts.detail;
                    detailEl.classList.remove('d-none');
                } else {
                    detailEl.textContent = '';
                    detailEl.classList.add('d-none');
                }

                metaEl.innerHTML = '';
                const metaList = Array.isArray(opts.meta) ? opts.meta.filter(function (m) { return m && m.text; }) : [];
                const hasMeta = metaList.length > 0;
                if (hasMeta) {
                    metaList.forEach(function (item) {
                        const cell = document.createElement('div');
                        if (item.label) {
                            const lbl = document.createElement('div');
                            lbl.className = 'dp-meta-label';
                            lbl.textContent = item.label;
                            cell.appendChild(lbl);
                        }
                        const val = document.createElement('div');
                        val.className = 'dp-meta-value';
                        if (item.icon) {
                            const icon = document.createElement('i');
                            icon.className = item.icon;
                            val.appendChild(icon);
                        }
                        const textNode = document.createElement('span');
                        textNode.textContent = item.text;
                        val.appendChild(textNode);
                        cell.appendChild(val);
                        metaEl.appendChild(cell);
                    });
                    metaEl.classList.remove('d-none');
                } else {
                    metaEl.classList.add('d-none');
                }

                summaryBodyEl.classList.toggle('d-none', !hasDetail && !hasMeta);
            }

            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        };
    })();
</script>
