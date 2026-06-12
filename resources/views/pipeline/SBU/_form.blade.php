{{-- resources/views/pipeline/SBU/_form.blade.php --}}
<input type="hidden" id="selectedPartnerId" value="">
<input type="hidden" id="selectedPartnerName" value="">
<input type="hidden" id="selectedWilayahKabKota" value="">
<input type="hidden" id="selectedWilayahProvinsi" value="">
<input type="hidden" id="selectedWilayahProvinsiId" value="">
<style>
    .badge-new {
    display: inline-block;
    padding: 2px 6px;
    background: #f59e0b;
    color: white;
    font-size: 9px;
    font-weight: 600;
    border-radius: 999px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-left: 6px;
    vertical-align: middle;
    animation: pulse 1s ease-in-out;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
    100% { transform: scale(1); opacity: 1; }
}
    .req { color: #ef4444; }
    .btn-generate-partner {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #f59e0b;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s;
}

.btn-generate-partner:hover {
    background: #d97706;
    transform: translateY(-1px);
}

.alert {
    margin-bottom: 12px;
}
/* Modal Popup Awal */
.initial-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    padding: 20px;
}

.initial-modal-box {
    background: white;
    border-radius: 24px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    animation: modalSlideIn 0.3s ease-out;
}

.initial-modal-header {
    padding: 24px 28px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 24px 24px 0 0;
    color: white;
}

.initial-modal-header h2 {
    font-size: 20px;
    font-weight: 700;
    margin: 0 0 4px 0;
}

.initial-modal-header p {
    font-size: 13px;
    opacity: 0.85;
    margin: 0;
}

.initial-modal-body {
    padding: 28px;
}

.initial-modal-footer {
    padding: 16px 28px 28px;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

/* Dropdown Searchable Styles */
.searchable-select {
    position: relative;
    width: 100%;
}

.searchable-select-trigger {
    width: 100%;
    height: 46px;
    padding: 0 16px;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    color: #1e293b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.2s;
}

.searchable-select-trigger:hover {
    border-color: #cbd5e1;
}

.searchable-select-trigger.active {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.searchable-select-placeholder {
    color: #94a3b8;
}

.searchable-select-arrow {
    transition: transform 0.2s;
    color: #94a3b8;
}

.searchable-select-trigger.active .searchable-select-arrow {
    transform: rotate(180deg);
}

.searchable-select-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    margin-top: 8px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    display: none;
    max-height: 320px;
    overflow: hidden;
}

.searchable-select-dropdown.show {
    display: block;
}

.searchable-select-search {
    padding: 12px;
    border-bottom: 1px solid #e2e8f0;
}

.searchable-select-search-input {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 13px;
    outline: none;
    transition: all 0.2s;
}

.searchable-select-search-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.searchable-select-options {
    max-height: 240px;
    overflow-y: auto;
}

.searchable-select-option {
    padding: 12px 16px;
    cursor: pointer;
    transition: background 0.15s;
    border-bottom: 1px solid #f1f5f9;
}

.searchable-select-option:hover {
    background: #f8fafc;
}

.searchable-select-option.selected {
    background: #eff6ff;
    color: #2563eb;
}

.searchable-select-option:last-child {
    border-bottom: none;
}

.searchable-select-option-name {
    font-weight: 500;
    font-size: 14px;
    color: #1e293b;
}

.searchable-select-option-code {
    font-size: 11px;
    color: #94a3b8;
    margin-top: 2px;
}

.searchable-select-empty {
    padding: 24px;
    text-align: center;
    color: #94a3b8;
    font-size: 13px;
}

/* Loading Spinner */
.spinner-small {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid #e2e8f0;
    border-top-color: #667eea;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
#stakeholder_select option[data-is-new="true"] {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%) !important;
    border-left: 3px solid #0ea5e9 !important;
    font-weight: 500 !important;
    color: #0c4a6e !important;
}

#stakeholder_select option[data-is-new="true"]:hover {
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%) !important;
}
.btn-add-customer {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 200;
    font-size:14px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn-add-customer:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

/* Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}

.modal-container {
    position: relative;
    background: white;
    border-radius: 24px;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-bottom: none;
}

.modal-title {
    font-size: 18px;
    font-weight: 600;
    color: white;
    margin: 0;
}

.modal-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 999px;
    font-size: 20px;
    cursor: pointer;
    color: white;
    transition: all 0.2s;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
    color: white;
}

.modal-body {
    padding: 28px 24px;
    max-height: calc(90vh - 140px);
    overflow-y: auto;
    background: #ffffff;
}

/* Scrollbar styling untuk modal body */
.modal-body::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 24px;
    border-top: 1px solid #f0f0f0;
    background: #fafafa;
}

/* Button styles dalam modal */
.modal-footer .btn-secondary {
    padding: 10px 20px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 500;
    font-size: 14px;
    color: #64748b;
    transition: all 0.2s;
}

.modal-footer .btn-secondary:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #475569;
}

.modal-footer .btn-primary {
    padding: 10px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.2s;
}

.modal-footer .btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.modal-footer .btn-primary:active {
    transform: translateY(0);
}
.btn-secondary {
    padding: 8px 16px;
    background: white;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-secondary:hover {
    background: #f3f4f6;
}

.btn-primary {
    padding: 8px 16px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary:hover {
    background: #2563eb;
    transform: translateY(-1px);
}

/* Form Groups dalam Modal */
.modal-body .form-group {
    margin-bottom: 16px;
}

.modal-body .form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
    font-size: 14px;
    color: #374151;
}

.modal-body .form-group input,
.modal-body .form-group select,
.modal-body .form-group textarea {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.2s;
}

.modal-body .form-group input:focus,
.modal-body .form-group select:focus,
.modal-body .form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}
.multi-select-container {
    position: relative;
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #fff;
}

.multi-select-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    padding: 8px;
    min-height: 44px;
    border-bottom: 1px solid #e2e8f0;
}

.multi-select-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 8px 4px 12px;
    background: #e0e7ff;
    color: #1e40af;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}

.multi-select-tag-remove {
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.1);
    color: #1e40af;
    font-size: 14px;
    font-weight: bold;
}

.multi-select-tag-remove:hover {
    background: rgba(0, 0, 0, 0.2);
}

.multi-select-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    cursor: pointer;
}

.multi-select-placeholder {
    color: #3b82f6;
    font-size: 13px;
    font-weight: 500;
}

.multi-select-arrow {
    color: #94a3b8;
    font-size: 10px;
    transition: transform 0.2s;
}

.multi-select-trigger.active .multi-select-arrow {
    transform: rotate(180deg);
}

.multi-select-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    z-index: 100;
    display: none;
    margin-top: 4px;
}

.multi-select-dropdown.show {
    display: block;
}

.multi-select-search {
    padding: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.multi-select-search-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    outline: none;
}

.multi-select-search-input:focus {
    border-color: #3b82f6;
}

.multi-select-options {
    max-height: 250px;
    overflow-y: auto;
}

.multi-select-option {
    padding: 10px 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

.multi-select-option:hover {
    background: #f8fafc;
}

.multi-select-option input {
    margin: 0;
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.multi-select-option label {
    cursor: pointer;
    font-size: 14px;
    color: #1e293b;
    margin: 0;
    flex: 1;
}
</style>
<style>
.stakeholder-text {
    display: inline-block;
    padding: 0.25rem 0;
    font-size: 0.7rem;
    color: #1e293b;
    line-height: 1.5;
}

.btn-remove-item {
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 0.25rem;
    transition: all 0.2s;
}

.btn-remove-item:hover {
    background-color: #fef2f2;
    color: #dc2626;
}

.btn-remove-item svg {
    width: 1rem;
    height: 1rem;
}

/* Table styling */
.items-table {
    width: 100%;
    border-collapse: collapse;
}

.items-table th {
    background-color: #f8fafc;
    padding: 0.75rem;
    text-align: left;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #475569;
    border-bottom: 2px solid #e2e8f0;
}

.items-table td {
    padding: 0.75rem;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: middle;
}

.items-table tbody tr:hover {
    background-color: #f8fafc;
}

.text-center {
    text-align: center;
}
</style>
<style>
    .form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
    }
    
    .form-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .form-section-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .form-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }
    
    .form-section-subtitle {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 1px;
    }
    
    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 4px;
        display: block;
    }
    
    .form-control {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff;
        transition: all 0.15s;
        outline: none;
    }
    
    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    
    .form-control.error {
        border-color: #dc2626;
    }
    
    .form-textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff;
        transition: all 0.15s;
        outline: none;
        min-height: 80px;
    }
    
    .form-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    
    .form-select {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff;
        transition: all 0.15s;
        outline: none;
        cursor: pointer;
    }
    
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    
    .items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    
    .items-table th {
        padding: 10px 12px;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .items-table td {
        padding: 8px 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .items-table tfoot td {
        padding: 12px;
        border-top: 2px solid #e2e8f0;
        font-weight: 600;
    }
    
    .btn-add-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #f8fafc;
        border: 1.5px dashed #cbd5e1;
        border-radius: 8px;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }
    
    .btn-add-item:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }
    
    .btn-remove-item {
        color: #dc2626;
        background: #fef2f2;
        border: none;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.15s;
    }
    
    .btn-remove-item:hover {
        background: #fee2e2;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    
    .info-row {
        display: flex;
        flex-direction: column;
    }
    
    .text-right {
        text-align: right;
    }
    /* ===== MODAL STYLES ===== */
.so-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(2px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
}

.so-modal-overlay.is-open {
    display: flex;
}

.so-modal-box {
    background: white;
    border-radius: 16px;
    width: 100%;
    max-width: 1000px;
    max-height: 85vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.so-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f8fafc;
    border-radius: 16px 16px 0 0;
}

.so-modal-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.so-modal-close {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 1px solid #e2e8f0;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s;
}

.so-modal-close:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.so-modal-body {
    flex: 1;
    overflow-y: auto;
    padding: 0;
}

.so-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 0 0 16px 16px;
    display: flex;
    justify-content: flex-end;
}

/* Search and Filter Section */
.modal-search-section {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    background: white;
}

.modal-search-wrapper {
    position: relative;
    flex: 2;
}

.modal-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
}

.modal-search-input {
    width: 100%;
    height: 42px;
    padding: 0 16px 0 42px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    color: #1e293b;
    background: #fff;
    transition: all 0.2s;
    outline: none;
}

.modal-search-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.modal-filter-select {
    width: 180px;
    height: 42px;
    padding: 0 32px 0 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    color: #1e293b;
    background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 12px center / 16px 16px;
    appearance: none;
    -webkit-appearance: none;
    cursor: pointer;
    outline: none;
}

.modal-filter-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Table Styles */
.modal-table-container {
    overflow-x: auto;
    max-height: 400px;
    overflow-y: auto;
}

.modal-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.modal-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 10;
}

.modal-table td {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    color: #1e293b;
}

.modal-table tbody tr {
    cursor: pointer;
    transition: background 0.15s;
}

.modal-table tbody tr:hover {
    background: #f0f9ff;
}

.modal-table tbody tr:last-child td {
    border-bottom: none;
}

/* Badge Styles */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 8px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.3px;
    white-space: nowrap;
}

.badge-primary {
    background: #dbeafe;
    color: #1e40af;
}

.badge-success {
    background: #dcfce7;
    color: #14532d;
}

.badge-warning {
    background: #fef9c3;
    color: #854d0e;
}

.badge-default {
    background: #f1f5f9;
    color: #475569;
}

/* Button Styles */
.modal-select-btn {
    padding: 6px 12px;
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s;
}

.modal-select-btn:hover {
    background: #dbeafe;
    border-color: #3b82f6;
}

.modal-footer-btn {
    padding: 8px 20px;
    background: white;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s;
}

.modal-footer-btn:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}

/* Empty State */
.modal-empty {
    padding: 48px 24px;
    text-align: center;
    color: #94a3b8;
    font-size: 14px;
}

.modal-empty svg {
    margin: 0 auto 12px;
    width: 48px;
    height: 48px;
    color: #cbd5e1;
}
/* Generate Item Row Styles */
.generate-item-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 10px;
    transition: all 0.2s;
}

.generate-item-row:hover {
    background: #fff;
    border-color: #3b82f6;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.generate-item-info {
    flex: 1;
}

.generate-item-info > div:first-child {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 4px;
}

.generate-item-kode {
    font-size: 11px;
    color: #64748b;
    display: flex;
    gap: 8px;
}

.generate-item-price {
    font-weight: 600;
    color: #2563eb;
    margin-top: 4px;
    font-size: 13px;
}

.generate-item-qty {
    width: 70px;
    height: 36px;
    padding: 0 8px;
    border: 1.5px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    text-align: center;
}

.generate-item-btn {
    padding: 6px 12px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s;
}

.generate-item-btn:hover {
    background: #1d4ed8;
}
/* Modal Accessories Styles */
.accessories-modal-body {
    padding: 20px;
    max-height: 60vh;
    overflow-y: auto;
}

.accessories-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.accessory-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    transition: all 0.2s;
}

.accessory-item:hover {
    background: #ffffff;
    border-color: #3b82f6;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.accessory-info {
    flex: 1;
}

.accessory-name {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 4px;
}

.accessory-name strong {
    color: #2563eb;
}

.accessory-details {
    font-size: 11px;
    color: #64748b;
    display: flex;
    gap: 12px;
    margin-bottom: 4px;
}

.accessory-price {
    font-weight: 600;
    color: #059669;
    font-size: 13px;
}

.accessory-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.accessory-qty {
    width: 70px;
    height: 36px;
    padding: 0 8px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13px;
    text-align: center;
    outline: none;
    transition: all 0.2s;
}

.accessory-qty:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.accessory-add-btn {
    padding: 8px 16px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
    white-space: nowrap;
}

.accessory-add-btn:hover {
    background: #1d4ed8;
}

.select-all-section {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 10px;
    padding: 16px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.select-all-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.select-all-checkbox {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #2563eb;
}

.select-all-label {
    font-weight: 600;
    color: #0369a1;
}

.select-all-btn {
    padding: 6px 14px;
    background: white;
    color: #2563eb;
    border: 1.5px solid #2563eb;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s;
}

.select-all-btn:hover {
    background: #2563eb;
    color: white;
}

/* Fix double scroll issue */
.so-modal-body {
    overflow-y: hidden;
    display: flex;
    flex-direction: column;
}

.modal-content-scrollable {
    overflow-y: auto;
    padding: 20px;
}
</style>
{{-- MODAL POPUP UNTUK PILIH WILAYAH (SEBELUM FORM) --}}
<div id="initialWilayahModal" class="initial-modal-overlay" style="display: none;">
    <div class="initial-modal-box">
        <div class="initial-modal-header">
            <h2>🏗️ Buat Pipeline Baru</h2>
            <p>Silakan pilih wilayah proyek terlebih dahulu</p>
        </div>
        <div class="initial-modal-body">
            {{-- Informasi SBU yang sedang login (readonly) --}}
            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label" style="font-size: 13px; font-weight: 600; margin-bottom: 8px;">
                    SBU <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="modal_sbu_info" 
                       class="form-control" 
                       value="{{ auth()->user()->sbuKoordinator->nama_sbu ?? 'SBU ' . auth()->user()->sbu_id }}" 
                       readonly 
                       style="background: #f3f4f6; cursor: not-allowed;">
                <input type="hidden" id="selectedSbuId" value="{{ auth()->user()->sbu_id }}">
            </div>
            
            {{-- Pilih Wilayah (Kabupaten/Kota) --}}
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-size: 13px; font-weight: 600; margin-bottom: 8px;">
                    Pilih Wilayah (Kabupaten/Kota) <span class="text-red-500">*</span>
                </label>
                <div id="wilayahSearchableSelect" class="searchable-select">
                    <div class="searchable-select-trigger">
                        <span class="searchable-select-placeholder">Memuat data wilayah...</span>
                        <span class="searchable-select-arrow">▼</span>
                    </div>
                    <div class="searchable-select-dropdown">
                        <div class="searchable-select-search">
                            <input type="text" class="searchable-select-search-input" placeholder="Ketik nama kabupaten/kota...">
                        </div>
                        <div class="searchable-select-options">
                            <div class="searchable-select-empty">
                                <div class="spinner-small" style="margin: 0 auto 10px;"></div>
                                <p>Memuat data wilayah...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="selectedWilayahId" value="">
                <input type="hidden" id="selectedWilayahName" value="">
                <input type="hidden" id="selectedWilayahProvinsiId" value="">
            </div>
            
            {{-- Partner Check Section --}}
            <div id="partnerCheckSection" style="margin-top: 20px; display: none;">
                <div id="partnerExistInfo" class="alert alert-success" style="display: none; padding: 12px; background: #dcfce7; border-radius: 8px; color: #166534; font-size: 13px;">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    ✓ Ada partner di wilayah ini
                </div>
                <div id="partnerNotExistInfo" style="display: none; padding: 12px; background: #fef9c3; border-radius: 8px; color: #854d0e; font-size: 13px;">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    ⚠️ Belum ada partner di wilayah ini
                    <div class="mt-3">
                        <button type="button" id="generatePartnerBtn" class="btn-generate-partner" onclick="generateTemporaryPartner()">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Generate Temporary Partner
                        </button>
                    </div>
                </div>
                <div id="partnerLoadingInfo" style="display: none; padding: 12px; background: #e0f2fe; border-radius: 8px; color: #0369a1; font-size: 13px;">
                    <div class="spinner-small" style="display: inline-block; margin-right: 8px;"></div>
                    Mengecek partner...
                </div>
            </div>
            {{-- Di dalam modal, setelah partnerCheckSection, tambahkan --}}
<div id="partnerSelectSection" style="margin-top: 20px; display: none;">
    <label class="form-label" style="font-size: 13px; font-weight: 600; margin-bottom: 8px;">
        Pilih Partner <span class="text-red-500">*</span>
    </label>
    <select id="partnerSelect" class="form-select" style="height: 46px;">
        <option value="">-- Pilih Partner --</option>
    </select>
    <p class="text-xs text-gray-500 mt-1">Partner yang tersedia di wilayah ini</p>
</div>
        </div>
        <div class="initial-modal-footer">
            <button type="button" class="btn-secondary" onclick="closeWilayahModalAndCancel()">Batal</button>
            <button type="button" class="btn-primary" id="confirmWilayahBtn" onclick="confirmWilayah()" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" disabled>Lanjutkan</button>
        </div>
    </div>
</div>
{{-- ============================================ --}}
{{-- INFORMASI PIPELINE & PROYEK (DIGABUNG) --}}
{{-- ============================================ --}}
<div id="pipelineFormContainer" style="display: none;">
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #e0f2fe; color: #0369a1;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Informasi Proyek</h3>
            <p class="form-section-subtitle">Data lengkap proyek</p>
        </div>
    </div>
    
    {{-- BARIS 1: SBU & PARTNER (HANYA UNTUK ADMIN PUSAT) --}}
    @if(auth()->user()->hasRole('admin_pusat'))
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <label class="form-label">Pilih SBU <span class="text-red-500">*</span></label>
            <select name="sbu_id" id="sbu_id" class="form-select @error('sbu_id') error @enderror" required>
                <option value="">-- Pilih SBU --</option>
                @foreach($sbus as $sbu)
                    <option value="{{ $sbu->id }}" {{ old('sbu_id') == $sbu->id ? 'selected' : '' }}>{{ $sbu->nama_sbu }}</option>
                @endforeach
            </select>
            @error('sbu_id')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Pilih Partner <span class="text-red-500">*</span></label>
            <select name="partner_id" id="partner_id" class="form-select @error('partner_id') error @enderror" required>
                <option value="">-- Pilih Partner --</option>
            </select>
            @error('partner_id')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    @endif
    
    <input type="hidden" name="partner_id" id="partner_id_hidden">
    {{-- BARIS 1: Pipeline Code, Pipeline Name, Status Pipeline (3 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="form-label">Kode Proyek<span class="text-red-500">*</span></label>
            <input type="text" name="pipeline_code" id="pipeline_code" value="{{ old('pipeline_code', $pipeline_code) }}" class="form-control bg-gray-100 @error('pipeline_code') error @enderror" readonly required>
            @error('pipeline_code')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Nama Proyek<span class="text-red-500">*</span></label>
            <input type="text" name="pipeline_name" id="pipeline_name" value="{{ old('pipeline_name') }}" class="form-control @error('pipeline_name') error @enderror" placeholder="Masukkan nama pipeline" required>
            @error('pipeline_name')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Status Proyek<span class="text-red-500">*</span></label>
            <select name="status" class="form-select @error('status') error @enderror" required>
                <option value="new" {{ old('status', 'new') == 'new' ? 'selected' : '' }}>New</option>
            </select>
            @error('status')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    
   {{-- BARIS 2: Wilayah Proyek, Alamat Proyek, Info Proyek (3 kolom) --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
    {{-- Wilayah Proyek --}}
    <div>
        <label class="form-label">Wilayah Proyek<span class="text-red-500">*</span></label>
        @if(auth()->user()->hasRole('admin_pusat'))
            <select name="kode_wilayah_id" id="wilayah-select" class="form-select @error('kode_wilayah_id') error @enderror" disabled>
                <option value="">-- Pilih Partner Terlebih Dahulu --</option>
            </select>
        @else
            {{-- Tampilkan wilayah yang dipilih dari modal --}}
            <input type="text" 
                   id="wilayah_proyek_display" 
                   class="form-control bg-gray-100" 
                   readonly 
                   disabled
                   placeholder="Pilih wilayah di modal sebelumnya">
            <input type="hidden" name="kode_wilayah_id" id="kode_wilayah_id_hidden" value="">
        @endif
        @error('kode_wilayah_id')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    {{-- Alamat Proyek --}}
    <div>
        <label class="form-label">Alamat Proyek<span class="text-red-500">*</span></label>
        <textarea name="alamat_proyek" rows="2" class="form-textarea @error('alamat_proyek') error @enderror" placeholder="Alamat lengkap proyek">{{ old('alamat_proyek') }}</textarea>
        @error('alamat_proyek')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    {{-- Info Proyek --}}
    <div>
        <label class="form-label">Sumber Informasi Proyek<span class="text-red-500">*</span></label>
        <select name="projectreg_type" id="projectreg_type" class="form-select @error('projectreg_type') error @enderror" required>
            <option value="">-- Pilih Informasi Proyek --</option>
            <option value="B" {{ old('projectreg_type') == 'B' ? 'selected' : '' }}>BCI - Asia</option>
            <option value="L" {{ old('projectreg_type') == 'L' ? 'selected' : '' }}>LPSE</option>
            <option value="S" {{ old('projectreg_type') == 'S' ? 'selected' : '' }}>Sosial Media</option>
            <option value="W" {{ old('projectreg_type') == 'W' ? 'selected' : '' }}>Website</option>
            <option value="O" {{ old('projectreg_type') == 'O' ? 'selected' : '' }}>Other</option>
        </select>
        @error('projectreg_type')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

     {{-- GARIS PEMISAH BARIS 1 KE BARIS 2 --}}
    <div class="border-t border-gray-200 my-6"></div>
    
    {{-- BARIS 3: Estimasi Project Value, Luas Proyek (2 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
        <div>
            <label class="form-label">Estimasi Nilai Proyek Keseluruhan</label>
            <div class="relative">
                <input type="text" 
                       name="estimate_value" 
                       id="estimate_value"
                       value="{{ old('estimate_value') }}"
                       class="form-control @error('estimate_value') error @enderror"
                       placeholder="0"
                       oninput="formatRupiah(this)">
            </div>
            @error('estimate_value')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Luas Proyek<span class="text-red-500">*</span></label>
            <div class="relative">
                <input type="text" name="luas_proyek" id="luas_proyek" value="{{ old('luas_proyek') }}" class="form-control @error('luas_proyek') error @enderror" placeholder="Masukkan luas proyek">
                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 pointer-events-none">m²</span>
            </div>
            @error('luas_proyek')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

     {{-- GARIS PEMISAH BARIS 1 KE BARIS 2 --}}
    <div class="border-t border-gray-200 my-6"></div>
    
    {{-- BARIS 4: Estimate Construction Start, Estimate Construction End, Estimasi Kirim Barang (3 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
        <div>
            <label class="form-label">Estimasi Tanggal Mulai Konstruksi</label>
            <input type="date" 
                   name="estimate_const_start" 
                   value="{{ old('estimate_const_start') }}"
                   class="form-control @error('estimate_const_start') error @enderror">
            @error('estimate_const_start')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Estimasi Tanggal Berakhir Konstruksi</label>
            <input type="date" 
                   name="estimate_const_end" 
                   value="{{ old('estimate_const_end') }}"
                   class="form-control @error('estimate_const_end') error @enderror">
            @error('estimate_const_end')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Estimasi Kirim Barang (Due Date)<span class="text-red-500">*</span></label>
            <input type="date" 
                   name="due_date_proyek" 
                   value="{{ old('estimasi_kirim_barang') }}"
                   class="form-control @error('estimasi_kirim_barang') error @enderror">
            @error('estimasi_kirim_barang')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

     {{-- GARIS PEMISAH BARIS 1 KE BARIS 2 --}}
    <div class="border-t border-gray-200 my-6"></div>
    
    {{-- BARIS 5: Suggested Product, Catatan (2 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
        <div>
            <label class="form-label">Produk Disarankan</label>
            
            <select name="suggested_product[]" 
                    id="suggested_product_original" 
                    multiple 
                    style="display: none;">
                @foreach($products as $product)
                    <option value="{{ $product->nama_produk }}" 
                            {{ in_array($product->nama_produk, old('suggested_product', [])) ? 'selected' : '' }}>
                        {{ $product->nama_produk }}
                    </option>
                @endforeach
            </select>
            
            <div class="multi-select-container" id="multiSelectContainer">
                <div class="multi-select-tags" id="multiSelectTags"></div>
                <div class="multi-select-trigger" id="multiSelectTrigger">
                    <span class="multi-select-placeholder">+ Tambah Produk</span>
                    <span class="multi-select-arrow">▼</span>
                </div>
                
                <div class="multi-select-dropdown" id="multiSelectDropdown">
                    <div class="multi-select-search">
                        <input type="text" id="multiSelectSearch" placeholder="Cari produk..." class="multi-select-search-input">
                    </div>
                    <div class="multi-select-options" id="multiSelectOptions">
                        @foreach($products as $product)
                            <div class="multi-select-option" data-value="{{ $product->nama_produk }}">
                                <input type="checkbox" class="multi-select-checkbox" value="{{ $product->nama_produk }}" id="opt_{{ $loop->index }}">
                                <label for="opt_{{ $loop->index }}">{{ $product->nama_produk }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            @error('suggested_product')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Catatan</label>
            <textarea name="catatan" rows="3" class="form-textarea @error('catatan') error @enderror" placeholder="Catatan untuk pipeline ini...">{{ old('catatan') }}</textarea>
            @error('catatan')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    
    {{-- BARIS 6: Collaboration (1 kolom) --}}
    <div class="grid grid-cols-1 gap-6 mt-4">
        <div>
            <label class="form-label">Kolaborasi</label>
            <div class="flex items-center gap-4 mt-2">
                <label class="inline-flex items-center">
                    <input type="radio" name="collaboration" value="Y" class="form-radio" {{ old('collaboration') == 'Y' ? 'checked' : '' }} disabled>
                    <span class="ml-2 text-sm">Ya (Y)</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="radio" name="collaboration" value="N" class="form-radio" {{ old('collaboration') == 'N' ? 'checked' : '' }} checked disabled>
                    <span class="ml-2 text-sm">Tidak (N)</span>
                </label>
            </div>
            <input type="hidden" name="collaboration" value="N">
            @error('collaboration')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

{{-- BCI Information --}}
<div id="bci-information-section" style="display: {{ old('projectreg_type') == 'B' ? 'block' : 'none' }};">
    <div class="form-card">
        <div class="form-section-header">
            <div class="form-section-icon" style="background: #dcfce7; color: #166534;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3 class="form-section-title">Project Information</h3>
                <!-- <p class="form-section-subtitle">Business Cycle Information</p> -->
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Project ID Manual (opsional) --}}
            <div>
                <label class="form-label">PROJECT ID (Opsional)</label>
                <input type="text" 
                       name="bci_id_manual" 
                       id="bci_id_manual"
                       value="{{ old('bci_id_manual') }}"
                       class="form-control @error('bci_id_manual') error @enderror"
                       placeholder="Isi jika ada">
                @error('bci_id_manual')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- BCI Stage dari database --}}
            <div>
                <label class="form-label">Project Stage <span class="text-red-500">*</span></label>
                <select name="bci_id" id="bci_id" class="form-select @error('bci_id') error @enderror">
                    <option value="">-- Pilih Project Stage --</option>
                    @foreach($bciList as $bci)
                        <option value="{{ $bci->id }}" 
                                data-stage="{{ $bci->bci_stage }}"
                                data-status="{{ $bci->bci_status }}"
                                data-kode="{{ $bci->kode_bci }}"
                                data-warna="{{ $bci->warna }}"
                                {{ old('bci_id') == $bci->id ? 'selected' : '' }}>
                            {{ $bci->bci_stage }}% - {{ $bci->bci_status }}
                        </option>
                    @endforeach
                </select>
                @error('bci_id')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- BCI Status Display (readonly) --}}
            <div>
                <label class="form-label">Project Status</label>
                <input type="text" 
                       id="bci_status_display"
                       class="form-control bg-gray-100" 
                       readonly
                       placeholder="Pilih Project Stage terlebih dahulu"
                       value="{{ old('bci_id') ? $bciList->firstWhere('id', old('bci_id'))?->bci_status . ' (' . $bciList->firstWhere('id', old('bci_id'))?->bci_stage . '%)' : '' }}">
            </div>
        </div>
    </div>
</div>

{{-- Pipeline Stakeholders --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Stakeholders</h3>
            <p class="form-section-subtitle">Para pemangku kepentingan dalam pipeline (Owner, Arsitek, Kontraktor)</p>
        </div>
    </div>

    {{-- ========== 1. OWNER TABLE ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-indigo-50 px-4 py-2 border-b flex justify-between items-center">
            <h4 class="font-semibold text-gray-800">Owner / Pemilik Proyek</h4>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openModalOwner()">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Owner
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="20%">Wilayah</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stakeholder-owner-table"></tbody>
            </table>
        </div>
    </div>

    {{-- ========== 2. ARSITEK / CONSULTANT TABLE ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-emerald-50 px-4 py-2 border-b flex justify-between items-center">
            <h4 class="font-semibold text-gray-800">Arsitek / Consultant</h4>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openModalArsitek()">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Arsitek
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="20%">Wilayah</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stakeholder-arsitek-table"></tbody>
            </table>
        </div>
    </div>

    {{-- ========== 3. KONTRAKTOR TABLE ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-amber-50 px-4 py-2 border-b flex justify-between items-center">
            <h4 class="font-semibold text-gray-800">Kontraktor</h4>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openModalKontraktor()">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kontraktor
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="20%">Wilayah</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stakeholder-kontraktor-table"></tbody>
            </table>
        </div>
    </div>
</div>
 {{-- Pipeline Documents --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #ede9fe; color: #5b21b6;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Documents</h3>
            <p class="form-section-subtitle">Dokumen-dokumen terkait pipeline</p>
            <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, PNG, DOC, DOCX, XLS, XLSX (Max: 2MB)</p>
        </div>
    </div>
    
    <div class="mb-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="form-label">Jenis Dokumen <span class="text-red-500">*</span></label>
                <select id="doc_type_select" class="form-select">
                    <option value="">-- Pilih Jenis Dokumen --</option>
                    @foreach($documentTypes as $type)
                        <option value="{{ $type->id }}" data-nama="{{ $type->nama }}">
                            {{ $type->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Upload File <span class="text-red-500">*</span></label>
                <input type="file" 
                       id="document_upload"
                       class="form-control" 
                       style="padding-top: 6px; padding-bottom: 6px; height: auto;"
                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
            </div>
            <div>
                <label class="form-label">Catatan</label>
                <input type="text" 
                       id="document_note"
                       class="form-control"
                       placeholder="Catatan (opsional)">
            </div>
            <div>
                <button type="button" class="btn-add-item w-full" onclick="addDocument()">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Dokumen
                </button>
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="items-table" id="documents-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Nama File</th>
                    <th width="25%">Tipe Dokumen</th>
                    <th width="30%">Catatan</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody id="documents-body">
                {{-- Dokumen akan ditambahkan via JavaScript --}}
            </tbody>
        </table>
    </div>
</div>

{{-- Pipeline Activity Management --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #e0e7ff; color: #4338ca;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Activity Management</h3>
            <p class="form-section-subtitle">Catatan aktivitas dan kunjungan pipeline</p>
        </div>
    </div>
    
    <div class="mb-4">
        <button type="button" class="btn-add-item" onclick="openActivityModal()">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Aktivitas
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="items-table" id="activities-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>  <!-- TAMBAHKAN KOLOM INI -->
                    <th width="10%">Customer</th>
                    <th width="12%">Type Visit</th>
                    <th width="20%">Subject</th>
                    <th width="25%">Result</th>
                    <th width="8%">Stage</th>
                    <th width="8%">PF%</th>
                    <!-- <th width="12%">User</th> -->
                    <th width="7%">Aksi</th>
                </tr>
            </thead>
            <tbody id="activities-body">
                {{-- Activities akan ditambahkan via JavaScript --}}
            </tbody>
        </table>
    </div>
</div>
 {{-- Action Bar --}}
            <div class="flex items-center justify-between mt-6 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
                <a href="{{ route('pipeline.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Batal
                </a>

                <div class="flex items-center gap-2">
                    <!-- <span class="text-xs text-gray-400">Total Estimasi:</span>
                    <span class="text-sm font-bold text-blue-700" id="action-bar-total">Rp 0</span> -->
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Pipeline
                    </button>
                </div>
            </div>

<!-- Modal untuk Activity Form -->
<div class="so-modal-overlay" id="activity-modal">
    <div class="so-modal-box" style="max-width: 500px; max-height: 85vh; display: flex; flex-direction: column;">
        <div class="so-modal-header">
            <h3>Tambah Aktivitas</h3>
            <button type="button" onclick="closeActivityModal()" class="so-modal-close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="so-modal-body" style="padding: 24px; overflow-y: auto; flex: 1;">
            <form id="activity-form">
                 <!-- TAMBAHKAN FIELD CUSTOMER DI SINI -->
                <div class="mb-4">
                    <label class="form-label">Customer <span class="text-red-500">*</span></label>
                    <select id="activity_customer" class="form-select">
                        <option value="">-- Pilih Customer --</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label">Tanggal Activity<span class="text-red-500">*</span></label>
                    <input type="date" 
                           id="activity_tanggal"
                           class="form-control"
                           value="{{ date('Y-m-d') }}"
                           >
                </div>
                  <!-- ========== DUE DATE (FIELD BARU) ========== -->
                <div class="mb-4">
                    <label class="form-label flex items-center gap-1">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Due Date Proyek
                    </label>
                    <input type="date" 
                           id="activity_due_date"
                           class="form-control"
                           value="">
                    <p class="text-xs text-gray-400 mt-1">Estimasi tanggal selesai proyek (dapat diubah)</p>
                </div>
                <!-- ========================================= -->
                
                <div class="mb-4">
                    <label class="form-label">Type Visit <span class="text-red-500">*</span></label>
                    <select id="activity_type_visit" class="form-select">
                        <option value="">-- Pilih Tipe Visit --</option>
                        @foreach($visitTypes as $visitType)
                            <option value="{{ $visitType->id }}" 
                                    data-name="{{ $visitType->name }}" class="capitalize" >
                                {{ $visitType->nama_visit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Subject <span class="text-red-500">*</span></label>
                    <input type="text" 
                           id="activity_subject"
                           class="form-control"
                           placeholder="Masukkan subject aktivitas"
                           >
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Result</label>
                    <textarea id="activity_result" 
                              class="form-textarea" 
                              rows="3"
                              placeholder="Hasil aktivitas / catatan penting..."></textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
    <label class="form-label">Stage</label>
    <select id="activity_stage" name="stage" class="form-select">
        <option value="">-- Pilih Stage --</option>
        @foreach($stages as $stage)
            <option value="{{ $stage->id }}" data-percent="{{ $stage->stage_percent }}">
                {{ $stage->stage_name }}
            </option>
        @endforeach
    </select>
</div>
                    <div>
    <label class="form-label">PF% (Probability Factor)</label>
    <select id="activity_pf" class="form-select">
        <option value="">-- Pilih PF --</option>
        @foreach($pfs as $pf)
            <option value="{{ $pf->id }}" data-percent="{{ $pf->pf_percent }}">
                {{ $pf->pf_name }} ({{ $pf->pf_percent }}%)
            </option>
        @endforeach
    </select>
</div>
                </div>
                
                <!-- <div class="mb-4">
                    <label class="form-label">User</label>
                    <input type="text" 
                           id="activity_user"
                           class="form-control"
                               value="{{ $currentUser ?? auth()->user()->name ?? '' }}"
           readonly>
                </div> -->
            </form>
        </div>
        
        <div class="so-modal-footer">
            <button type="button" class="modal-footer-btn" onclick="closeActivityModal()">Kembali</button>
            <button type="button" class="modal-footer-btn" style="background: #2563eb; color: white; border: none;" onclick="saveActivity()">Simpan</button>
        </div>
    </div>
</div>

{{-- MODAL PILIH CUSTOMER (POPUP) --}}
<div id="modalPilihCustomer" class="so-modal-overlay" onclick="closeModalPilihCustomer()">
    <div class="so-modal-box" style="max-width: 800px;" onclick="event.stopPropagation()">
        <div class="so-modal-header">
            <h3 id="modalPilihCustomerTitle">Pilih Customer</h3>
            <button onclick="closeModalPilihCustomer()" class="so-modal-close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="so-modal-body">
            <div class="modal-search-section">
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div class="modal-search-wrapper" style="flex: 1;">
                        <span class="modal-search-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" id="searchCustomerModal" class="modal-search-input" placeholder="Cari customer..." onkeyup="filterCustomerModal()">
                    </div>
                    
                    {{-- TOMBOL TAMBAH CUSTOMER --}}
                    <button type="button" 
                            onclick="openAddCustomerModal()" 
                            class="modal-select-btn" 
                            style="background: #10b981; color: white; border-color: #059669; white-space: nowrap;">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        + Tambah Customer
                    </button>
                </div>
            </div>

            <div class="modal-table-container">
                <table class="modal-table">
                    <thead>
                        <tr>
                            <th>Nama Perusahaan</th>
                            <th>PIC</th>
                            <th>Type</th>
                            <th>Partner</th>
                            <th>SBU</th>
                            <th>Wilayah</th>
                            <th style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="customerModalBody">
                        {{-- Data akan diisi via JS --}}
                    </tbody>
                </table>
            </div>
        </div>

        <div class="so-modal-footer">
            <button type="button" class="modal-footer-btn" onclick="closeModalPilihCustomer()">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal Popup untuk Tambah Customer -->
<div id="customerModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeCustomerModal()"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Customer Baru</h3>
            <button type="button" class="modal-close" onclick="closeCustomerModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="customerForm">
                <div class="form-group">
                    <label class="form-label">Nama Perusahaan<span class="req">*</span></label>
                    <input type="text" id="customer_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">NPWP</label>
                    <input type="text" id="customer_npwp" class="form-control" placeholder="xx.xxx.xxx.x-xxx.xxx">
                    <small class="text-gray-500 text-xs">Contoh: 01.234.567.8-901.234</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">PIC (Person In Charge) <span class="req">*</span></label>
                    <input type="text" id="customer_pic" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir </label>
                    <input type="date" id="tgl_lahir" class="form-control">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Type <span class="req">*</span></label>
                    <select id="customer_type" class="form-select" required>
                        <option value="">Pilih Type Customer</option>
                        @foreach($customerTypes as $type)
                            <option value="{{ $type->id }}" data-kelompok="{{ $type->kelompok ?? '' }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Tampilkan info partner yang sudah dipilih (readonly) --}}
                <div class="form-group">
                    <label class="form-label">Partner</label>
                    <input type="text" id="customer_partner_display" class="form-control" readonly disabled style="background-color: #f3f4f6;">
                    <input type="hidden" id="customer_partner" value="">
                      <input type="hidden" id="customer_sbu" value="{{ auth()->user()->sbu_id }}">
                  
                
                <div class="form-group">
                    <label class="form-label">Email<span class="req">*</span></label>
                    <input type="email" id="customer_email" class="form-control">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Telepon<span class="req">*</span></label>
                    <input type="tel" id="customer_phone" class="form-control">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Alamat<span class="req">*</span></label>
                    <textarea id="customer_address" class="form-control" rows="3"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeCustomerModal()">Batal</button>
            <button type="button" class="btn-primary" onclick="saveCustomer()">Simpan Customer</button>
        </div>
    </div>
</div>
</div>
<script>
    // ============ INITIALIZATION ============
document.addEventListener('DOMContentLoaded', function() {
    // Jangan tambah item default, biarkan user menambah melalui modal
    addItem(); 
    
    // Debug: check if stakeholder select exists
    const stakeholderSelect = document.getElementById('stakeholder_select');
    if (stakeholderSelect) {
        console.log('Stakeholder select found');
    } else {
        console.error('Stakeholder select not found');
    }
    
    // Debug: check if document upload exists
    const documentUpload = document.getElementById('document_upload');
    if (documentUpload) {
        console.log('Document upload found');
    } else {
        console.error('Document upload not found');
    }
});
    // ============ VARIABLE DECLARATIONS ============
    // Item management
    let itemCounter = 0;
    
    // Stakeholder management
    let stakeholderCounter = 0;
    const stakeholderList = [];
    
    // Document management
    let documentCounter = 0; // Hanya deklarasi SATU kali
    let selectedFiles = []; // Untuk menyimpan file yang dipilih
    
    const products = @json($products);
     const stagesData = @json($stages);
     const pfsData = @json($pfs);
    
    // ============ ITEM MANAGEMENT FUNCTIONS ============
   function addItemFromModal(productData) {
    itemCounter++;
    const tbody = document.getElementById('items-body');
    if (!tbody) {
        console.error('Items body not found');
        return;
    }
    
    const row = document.createElement('tr');
    row.id = `item-row-${itemCounter}`;
    row.setAttribute('data-product-id', productData.product_id);
    row.setAttribute('data-tipe', productData.kategori);
    row.innerHTML = `
        <td class="text-center">${itemCounter}</td>
        <td>
            <input type="hidden" name="items[${itemCounter}][product_id]" value="${productData.product_id}">
            <input type="hidden" name="items[${itemCounter}][kode_produk]" value="${productData.kode_produk}">
            <input type="hidden" name="items[${itemCounter}][nama_produk]" value="${productData.nama_produk}">
            <input type="hidden" name="items[${itemCounter}][unit_name]" value="${productData.unit}">
            <input type="hidden" name="items[${itemCounter}][category_name]" value="${productData.kategori}">
            <span class="text-sm font-medium">${productData.nama_produk}</span>
        </td>
        <td>
            <span class="text-sm">${productData.unit}</span>
        </td>
        <td>
            <input type="number" name="items[${itemCounter}][qty]" id="qty_${itemCounter}" class="form-control text-xs" style="height: 32px;" value="1" min="1" onchange="calculateItemTotal(${itemCounter})">
        </td>
        <td>
            <span class="text-sm font-medium" id="harga_display_${itemCounter}">Rp ${formatRupiahText(productData.harga)}</span>
            <input type="hidden" name="items[${itemCounter}][harga]" id="harga_${itemCounter}" value="${productData.harga}">
        </td>
        <td>
            <input type="number" name="items[${itemCounter}][diskon_persen]" id="diskon_persen_${itemCounter}" class="form-control text-xs" style="height: 32px;" value="0" min="0" max="100" step="0.1" onchange="calculateItemTotal(${itemCounter})">
        </td>
        <td>
            <input type="number" name="items[${itemCounter}][diskon_nominal]" id="diskon_nominal_${itemCounter}" class="form-control text-xs" style="height: 32px;" value="0" min="0" step="1000" onchange="calculateItemTotal(${itemCounter})">
        </td>
        <td>
            <span class="text-xs text-blue-700" id="total_display_${itemCounter}">${formatRupiahText(productData.harga)}</span>
            <input type="hidden" name="items[${itemCounter}][jumlah]" id="jumlah_${itemCounter}" value="${productData.harga}">
        </td>
        <td class="text-center">
            <div class="flex items-center gap-1">
                ${productData.kategori === 'main' ? `
                <button type="button" class="btn-view" style="padding: 4px;" onclick="openAccessoriesModal('${productData.product_id}', ${itemCounter})" title="Generate Aksesoris">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </button>
                ` : ''}
                <button type="button" class="btn-remove-item" onclick="removeItem(${itemCounter})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </td>
    `;
    tbody.appendChild(row);
    
    // Panggil calculateItemTotal setelah row ditambahkan
    setTimeout(() => {
        calculateItemTotal(itemCounter);
    }, 100);
}
    
    function selectProduct(select, rowId) {
    const option = select.options[select.selectedIndex];
    const kode = option.dataset.kode || '';
    const nama = option.dataset.nama || '';
    const satuan = option.dataset.satuan || '';
    const harga = option.dataset.harga || 0;
    
    document.getElementById(`kode_produk_${rowId}`).value = kode;
    document.getElementById(`nama_produk_${rowId}`).value = nama;
    document.getElementById(`nama_produk_display_${rowId}`).value = nama;
    document.getElementById(`unit_${rowId}`).value = satuan;
    document.getElementById(`harga_${rowId}`).value = harga;
    
    calculateItemTotal(rowId);
}
    
    function calculateItemTotal(rowId) {
    // Cek apakah element qty ada
    const qtyElement = document.getElementById(`qty_${rowId}`);
    if (!qtyElement) {
        console.error(`Qty element for row ${rowId} not found`);
        return;
    }
    const qty = parseFloat(qtyElement.value) || 0;
    
    // Cek apakah element harga hidden ada
    const hargaInput = document.getElementById(`harga_${rowId}`);
    if (!hargaInput) {
        console.error(`Harga input for row ${rowId} not found`);
        return;
    }
    const harga = parseFloat(hargaInput.value) || 0;
    
    // Cek apakah element diskon persen ada
    const diskonPersenElement = document.getElementById(`diskon_persen_${rowId}`);
    const diskonPersen = diskonPersenElement ? parseFloat(diskonPersenElement.value) || 0 : 0;
    
    // Cek apakah element diskon nominal ada
    const diskonNominalElement = document.getElementById(`diskon_nominal_${rowId}`);
    let diskonNominal = diskonNominalElement ? parseFloat(diskonNominalElement.value) || 0 : 0;
    
    // Bulatkan diskon nominal ke bilangan bulat
    if (diskonNominalElement) {
        diskonNominal = Math.round(diskonNominal);
        diskonNominalElement.value = diskonNominal;
    }
    
    let hargaSetelahDiskon = harga;
    
    // Jika diskon persen diisi, hitung diskon nominal berdasarkan persen dan qty
    if (diskonPersen > 0) {
        // Hitung diskon per unit
        const diskonPerUnit = harga * (diskonPersen / 100);
        // Total diskon = diskon per unit * qty, bulatkan ke integer
        diskonNominal = Math.round(diskonPerUnit * qty);
        
        // Update input diskon nominal
        if (diskonNominalElement) {
            diskonNominalElement.value = diskonNominal;
        }
        
        hargaSetelahDiskon = harga - diskonPerUnit;
    } else if (diskonNominal > 0 && qty > 0) {
        // Jika diskon nominal diisi manual, hitung harga setelah diskon
        const diskonPerUnit = diskonNominal / qty;
        hargaSetelahDiskon = harga - diskonPerUnit;
    }
    
    const total = hargaSetelahDiskon * qty;
    
    // Update total display
    const totalDisplay = document.getElementById(`total_display_${rowId}`);
    if (totalDisplay) {
        totalDisplay.textContent = formatRupiahText(total);
    } else {
        console.error(`Total display for row ${rowId} not found`);
    }
    
    // Update hidden input - bulatkan juga total ke 2 desimal (untuk uang)
    const jumlahInput = document.getElementById(`jumlah_${rowId}`);
    if (jumlahInput) {
        jumlahInput.value = total.toFixed(2);
    } else {
        console.error(`Jumlah input for row ${rowId} not found`);
    }
    
    calculateTotals();
}
    
  function calculateTotals() {
    // Simpan posisi scroll
    const scrollX = window.scrollX;
    const scrollY = window.scrollY;
    
    let subtotal = 0;
    const jumlahInputs = document.querySelectorAll('input[name$="[jumlah]"]');
    jumlahInputs.forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });
    
    const diskonElement = document.getElementById('diskon');
    const diskon = diskonElement ? parseFloat(diskonElement.value) || 0 : 0;
    
    const setelahDiskon = subtotal - diskon;
    
    // PPN OTOMATIS 11%
    const ppn = setelahDiskon * 0.11;
    
    // Update PPN display
    const ppnDisplay = document.getElementById('ppn_display');
    const ppnInput = document.getElementById('ppn');
    if (ppnDisplay && ppnInput) {
        ppnInput.value = ppn;
        ppnDisplay.value = ppn > 0 ? 'Rp ' + Math.round(ppn).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
    }
    
    const grandTotal = setelahDiskon + ppn;
    
    // Update subtotal display
    const subtotalElement = document.getElementById('subtotal');
    if (subtotalElement) {
        subtotalElement.textContent = formatRupiahText(subtotal);
    }
    
    // Update grand total display
    const grandTotalElement = document.getElementById('display-grand-total');
    if (grandTotalElement) {
        grandTotalElement.textContent = formatRupiahText(grandTotal);
    }
    
    // Update action bar total jika ada
    const actionBarTotal = document.getElementById('action-bar-total');
    if (actionBarTotal) {
        actionBarTotal.textContent = formatRupiahText(grandTotal);
    }
    
    // Kembalikan posisi scroll
    window.scrollTo(scrollX, scrollY);
}
    
    function removeItem(rowId) {
    const row = document.getElementById(`item-row-${rowId}`);
    if (row) {
        row.remove();
        calculateTotals();
        renumberItems();
    }
}
    
    function renumberItems() {
        const rows = document.querySelectorAll('#items-body tr');
        rows.forEach((row, index) => {
            const newNumber = index + 1;
            const cell = row.querySelector('td:first-child');
            if (cell) cell.textContent = newNumber;
        });
    }
    
// ============ STAKEHOLDER MANAGEMENT (MODAL POP-UP) ============

let ownerCounter = 0, arsitekCounter = 0, kontraktorCounter = 0;
let ownerList = [], arsitekList = [], kontraktorList = [];
let customerData = []; // simpan data customer
let currentTableTarget = ''; // 'owner', 'arsitek', 'kontraktor'

// Buka modal untuk Owner
function openModalOwner() {
    currentTableTarget = 'owner';
    document.getElementById('modalPilihCustomerTitle').textContent = 'Pilih Customer (Owner)';
    openModalPilihCustomer();
}

// Buka modal untuk Arsitek
function openModalArsitek() {
    currentTableTarget = 'arsitek';
    document.getElementById('modalPilihCustomerTitle').textContent = 'Pilih Customer (Arsitek)';
    openModalPilihCustomer();
}

// Buka modal untuk Kontraktor
function openModalKontraktor() {
    currentTableTarget = 'kontraktor';
    document.getElementById('modalPilihCustomerTitle').textContent = 'Pilih Customer (Kontraktor)';
    openModalPilihCustomer();
}

// Buka modal dan load data
function openModalPilihCustomer() {
    const modal = document.getElementById('modalPilihCustomer');
    if (modal) {
        modal.classList.add('is-open');
        
        // Reset search
        document.getElementById('searchCustomerModal').value = '';
        
        // Load data customer
        loadCustomerToModal();
    }
}

function closeModalPilihCustomer() {
    const modal = document.getElementById('modalPilihCustomer');
    if (modal) {
        modal.classList.remove('is-open');
    }
}

// Load customer ke modal
function loadCustomerToModal() {
    const partnerId = document.getElementById('selectedPartnerId').value;
    
    if (!partnerId) {
        document.getElementById('customerModalBody').innerHTML = `
            <tr><td colspan="7" class="modal-empty">Tidak Ada Customer</td>
        `;
        return;
    }
    
    fetch(`/ajax/stakeholders-by-partner/${partnerId}`)
        .then(res => res.json())
        .then(data => {
            customerData = data;
            renderCustomerModal();
        })
        .catch(err => {
            console.error('Error:', err);
            document.getElementById('customerModalBody').innerHTML = `
                <tr><td colspan="7" class="modal-empty">Gagal memuat data</td>
            `;
        });
}

// Render customer ke modal
// Render customer ke modal
function renderCustomerModal() {
    const searchText = document.getElementById('searchCustomerModal')?.value.toLowerCase() || '';
    const tbody = document.getElementById('customerModalBody');
    
    if (!tbody) return;
    
    // 🔥 AMBIL ID CUSTOMER YANG BARU DITAMBAHKAN (misal dari session atau variable) 🔥
    const newCustomerIds = window.newlyAddedCustomers || [];
    
    let html = '';
    
    customerData.forEach(customer => {
        // Filter berdasarkan kelompok yang dipilih
        let isMatch = false;
        if (currentTableTarget === 'owner' && customer.kelompok === 'owner') isMatch = true;
        else if (currentTableTarget === 'arsitek' && customer.kelompok === 'arsitek') isMatch = true;
        else if (currentTableTarget === 'kontraktor' && customer.kelompok === 'contractor') isMatch = true;
        
        // Filter search
        const namaMatch = (customer.nama_perusahaan || '').toLowerCase().includes(searchText);
        const picMatch = (customer.pic || '').toLowerCase().includes(searchText);
        
        if (isMatch && (searchText === '' || namaMatch || picMatch)) {
            // 🔥 CEK APAKAH CUSTOMER BARU 🔥
            const isNew = newCustomerIds.includes(customer.id);
            const newBadge = isNew ? '<span class="badge-new ml-2">NEW</span>' : '';
            const rowStyle = isNew ? 'style="background-color: #fef3c7; transition: background-color 0.5s;"' : '';
            
            html += `
                <tr onclick="pilihCustomer('${customer.id}', '${escapeHtml(customer.nama_perusahaan)}', '${escapeHtml(customer.pic || '-')}', '${escapeHtml(customer.partner || '-')}', '${escapeHtml(customer.sbu || '-')}', '${escapeHtml(customer.wilayah || '-')}')" style="cursor: pointer;" ${rowStyle}>
                    <td style="padding: 12px 16px;">
                        <strong>${escapeHtml(customer.nama_perusahaan)}</strong>${newBadge}
                    </td>
                    <td style="padding: 12px 16px;">${escapeHtml(customer.pic || '-')}</td>
                    <td style="padding: 12px 16px;"><span class="badge badge-default">${escapeHtml(customer.type || '-')}</span></td>
                    <td style="padding: 12px 16px;">${escapeHtml(customer.partner || '-')}</td>
                    <td style="padding: 12px 16px;">${escapeHtml(customer.sbu || '-')}</td>
                    <td style="padding: 12px 16px;">${escapeHtml(customer.wilayah || '-')}</td>
                    <td style="text-align: center;">
                        <button type="button" class="modal-select-btn" onclick="event.stopPropagation(); pilihCustomer('${customer.id}', '${escapeHtml(customer.nama_perusahaan)}', '${escapeHtml(customer.pic || '-')}', '${escapeHtml(customer.partner || '-')}', '${escapeHtml(customer.sbu || '-')}', '${escapeHtml(customer.wilayah || '-')}')">
                            Pilih
                        </button>
                    </td>
                </td>
            `;
        }
    });
    
    if (html === '') {
        html = `<tr><td colspan="7" class="modal-empty">Tidak ada customer</td></tr>`;
    }
    
    tbody.innerHTML = html;
    
    // 🔥 HAPUS TANDA NEW SETELAH 3 DETIK 🔥
    if (newCustomerIds.length > 0) {
        setTimeout(() => {
            window.newlyAddedCustomers = [];
            renderCustomerModal(); // Re-render tanpa badge NEW
        }, 3000);
    }
}

// Filter customer di modal
function filterCustomerModal() {
    renderCustomerModal();
}

// Pilih customer dan tambah ke tabel
function pilihCustomer(id, nama, pic, partner, sbu, wilayah) {
    let targetTableId, list, counter, roleType;
    
    if (currentTableTarget === 'owner') {
        targetTableId = 'stakeholder-owner-table';
        list = ownerList;
        counter = ++ownerCounter;
        roleType = 'owner';
    } else if (currentTableTarget === 'arsitek') {
        targetTableId = 'stakeholder-arsitek-table';
        list = arsitekList;
        counter = ++arsitekCounter;
        roleType = 'arsitek';
    } else {
        targetTableId = 'stakeholder-kontraktor-table';
        list = kontraktorList;
        counter = ++kontraktorCounter;
        roleType = 'kontraktor';
    }
    
    // Cek duplikat
    if (list.includes(id)) {
        alert('Customer sudah ditambahkan!');
        closeModalPilihCustomer();
        return;
    }
    
    list.push(id);
    
    const tbody = document.getElementById(targetTableId);
    const row = document.createElement('tr');
    row.innerHTML = `
        <td class="text-center">${counter}</td>
        <td>
            <input type="hidden" name="stakeholders[${roleType}][${counter}][cust_id]" value="${id}">
            <span class="stakeholder-text">${escapeHtml(nama)}</span>
        </td>
        <td><span class="stakeholder-text">${escapeHtml(pic)}</span></td>
        <td><span class="stakeholder-text">${escapeHtml(partner)}</span></td>
        <td><span class="stakeholder-text">${escapeHtml(sbu || '-')}</span></td>
        <td><span class="stakeholder-text">${escapeHtml(wilayah)}</span></td>
        <td class="text-center">
            <button type="button" class="btn-remove-item" onclick="this.closest('tr').remove(); ${roleType}List = ${roleType}List.filter(i => i != '${id}'); updateActivityCustomerDropdown();">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </td>
    `;
    tbody.appendChild(row);
    
    closeModalPilihCustomer();
    updateActivityCustomerDropdown();
}
    
   // ============ DOCUMENT MANAGEMENT FUNCTIONS ============

// let documentCounter = 0;
// let selectedFiles = [];

function addDocument() {
    const typeSelect = document.getElementById('doc_type_select');
    const fileInput = document.getElementById('document_upload');
    const noteInput = document.getElementById('document_note');
    
    // Validasi pilih jenis dokumen
    if (!typeSelect.value) {
        alert('Pilih jenis dokumen terlebih dahulu!');
        typeSelect.focus();
        return;
    }
    
    // Validasi pilih file
    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Pilih file terlebih dahulu!');
        fileInput.focus();
        return;
    }
    
    const selectedOption = typeSelect.options[typeSelect.selectedIndex];
    const typeNama = selectedOption.dataset.nama || selectedOption.text;
    const file = fileInput.files[0];
    const catatan = noteInput.value.trim();
    
    // Validasi ukuran file (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file maksimal 2MB!');
        return;
    }
    
    documentCounter++;
    
    // Simpan ke selectedFiles array
    selectedFiles.push({
        id: documentCounter,
        typeId: typeSelect.value,
        typeNama: typeNama,
        file: file,
        fileName: file.name,
        note: catatan
    });
    
    // Tampilkan ke tabel
    renderDocumentsTable();
    
    // Reset input
    typeSelect.selectedIndex = 0;
    fileInput.value = '';
    noteInput.value = '';
}

function renderDocumentsTable() {
    const tbody = document.getElementById('documents-body');
    if (!tbody) return;
    
    let html = '';
    
    selectedFiles.forEach((doc, index) => {
        const no = index + 1;
        html += `
            <tr id="document-row-${doc.id}">
                <td class="text-center">${no}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <span class="text-sm">${escapeHtml(doc.fileName)}</span>
                    </div>
                    <input type="hidden" name="documents[${doc.id}][type_doc_id]" value="${doc.typeId}">
                    <input type="hidden" name="documents[${doc.id}][note]" value="${escapeHtml(doc.note)}">
                    <input type="file" 
                           name="documents[${doc.id}][file]" 
                           style="display: none;" 
                           id="doc-file-${doc.id}">
                </td>
                <td>
                    <span class="badge-doc">${escapeHtml(doc.typeNama)}</span>
                </td>
                <td>
                    <span class="text-sm text-gray-600">${escapeHtml(doc.note) || '-'}</span>
                </td>
                <td class="text-center">
                    <button type="button" class="btn-remove-item" onclick="removeDocument(${doc.id})">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </td>
            </tr>
        `;
    });
    
    if (selectedFiles.length === 0) {
        html = `
            <tr>
                <td colspan="5" class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p>Belum ada dokumen yang ditambahkan</p>
                </td>
            </tr>
        `;
    }
    
    tbody.innerHTML = html;
    
    // Set file ke hidden input untuk setiap dokumen
    selectedFiles.forEach(doc => {
        const hiddenInput = document.getElementById(`doc-file-${doc.id}`);
        if (hiddenInput && doc.file) {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(doc.file);
            hiddenInput.files = dataTransfer.files;
        }
    });
}

function removeDocument(rowId) {
    // Hapus dari array
    const index = selectedFiles.findIndex(f => f.id === rowId);
    if (index > -1) {
        selectedFiles.splice(index, 1);
    }
    
    // Render ulang tabel
    renderDocumentsTable();
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
    
    // ============ UTILITY FUNCTIONS ============
    function formatRupiah(angka) {
        if (!angka) return '';
        const number = angka.value.replace(/[^,\d]/g, '').toString();
        const split = number.split(',');
        const sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        const ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        
        if (ribuan) {
            const separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        angka.value = split[1] != undefined ? 'Rp ' + rupiah + ',' + split[1] : 'Rp ' + rupiah;
    }
    
    function formatRupiahText(angka) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
    }
   function formatRupiahDiskon(input) {
    // Nonaktifkan scroll sementara
    document.body.style.overflow = 'hidden';
    
    // Hapus semua karakter non-digit
    let nilai = input.value.replace(/[^\d]/g, '');
    
    // Konversi ke number
    let angka = parseInt(nilai) || 0;
    
    // Update hidden input
    const hiddenInput = document.getElementById('diskon');
    if (hiddenInput) {
        hiddenInput.value = angka;
    }
    
    // Format tampilan dengan Rp dan titik
    if (angka > 0) {
        input.value = 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    } else {
        input.value = 'Rp 0';
    }
    
    // Aktifkan kembali scroll
    document.body.style.overflow = '';
    
    // Panggil calculateTotals untuk update perhitungan
    calculateTotals();
}
    
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // ============ INITIALIZATION ============
    document.addEventListener('DOMContentLoaded', function() {
        // Add initial item
        addItem();
        
        // Debug: check if stakeholder select exists
        const stakeholderSelect = document.getElementById('stakeholder_select');
        if (stakeholderSelect) {
            console.log('Stakeholder select found');
        } else {
            console.error('Stakeholder select not found');
        }
        
        // Debug: check if document upload exists
        const documentUpload = document.getElementById('document_upload');
        if (documentUpload) {
            console.log('Document upload found');
        } else {
            console.error('Document upload not found');
        }
    });

    // ============ MODAL FUNCTIONS ============
let currentItemRow = null;
let selectedMainProduct = null;
let accessoryItems = [];

function openModal(rowId = null) {
    document.getElementById('product-modal').classList.add('is-open');
    // Reset filter
    document.getElementById('modal-search').value = '';
    document.getElementById('modal-filter').value = '';
    filterProducts();
    
    // Set current row jika ada (untuk edit)
    currentItemRow = rowId;
}

function closeModal() {
    document.getElementById('product-modal').classList.remove('is-open');
    currentItemRow = null;
}

function filterProducts() {
    const searchText = document.getElementById('modal-search').value.toLowerCase();
    const filterType = document.getElementById('modal-filter').value;
    const rows = document.querySelectorAll('.modal-product-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        // Ambil data dari attribute, bukan dari text content
        const kode = row.getAttribute('data-kode')?.toLowerCase() || '';
        const nama = row.getAttribute('data-nama')?.toLowerCase() || '';
        const tipe = row.getAttribute('data-tipe');
        
        let matchSearch = searchText === '' || kode.includes(searchText) || nama.includes(searchText);
        let matchFilter = filterType === '' || tipe === filterType;
        
        if (matchSearch && matchFilter) {
            row.style.display = 'table-row';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Show empty state if no products visible
    const emptyState = document.querySelector('.modal-empty');
    if (emptyState) {
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

function selectProductFromModal(button) {
    const row = button.closest('.modal-product-row');
    const productId = row.getAttribute('data-id');
    const kode = row.getAttribute('data-kode');
    const nama = row.getAttribute('data-nama');
    const tipe = row.getAttribute('data-tipe');
    const satuan = row.getAttribute('data-satuan');
    const harga = row.getAttribute('data-harga');
    
    // Cek duplikat produk
    const duplicateCheck = isProductExists(productId, currentItemRow);
    
    if (duplicateCheck.exists) {
        // Jika produk sudah ada
        if (tipe === 'main') {
            // Untuk produk main, tampilkan alert dan batalkan
            showDuplicateAlert(nama);
            closeModal();
            return;
        } else {
            // Untuk aksesoris, tawarkan untuk menambah quantity
            const confirmAdd = confirm(`Produk "${nama}" sudah ada. Apakah Anda ingin menambah quantity?`);
            if (confirmAdd) {
                // Tambah quantity ke row yang sudah ada
                const existingRow = duplicateCheck.row;
                const qtyInput = existingRow.querySelector(`#qty_${duplicateCheck.rowId}`);
                if (qtyInput) {
                    const currentQty = parseFloat(qtyInput.value) || 1;
                    qtyInput.value = currentQty + 1;
                    calculateItemTotal(duplicateCheck.rowId);
                }
            }
            closeModal();
            return;
        }
    }
    
    // Jika produk belum ada, lanjutkan seperti biasa
    if (currentItemRow) {
        // Update existing item
        updateItemRow(currentItemRow, {
            product_id: productId,
            kode_produk: kode,
            nama_produk: nama,
            kategori: tipe,
            unit: satuan,
            harga: harga
        });
    } else {
        // Add new item
        addItemFromModal({
            product_id: productId,
            kode_produk: kode,
            nama_produk: nama,
            kategori: tipe,
            unit: satuan,
            harga: harga
        });
    }
    
    // Jika tipe produk adalah MAIN
    if (tipe === 'main') {
        selectedMainProduct = {
            id: productId,
            kode: kode,
            nama: nama,
            rowId: currentItemRow || itemCounter
        };
    }
    
    closeModal();
}
function addItemFromModal(productData) {
    itemCounter++;
    const tbody = document.getElementById('items-body');
    if (!tbody) {
        console.error('Items body not found');
        return;
    }
    
    const row = document.createElement('tr');
    row.id = `item-row-${itemCounter}`;
    row.setAttribute('data-product-id', productData.product_id);
    row.setAttribute('data-tipe', productData.kategori);
    row.innerHTML = `
        <td class="text-center">${itemCounter}</td>
        <td>
            <input type="hidden" name="items[${itemCounter}][product_id]" value="${productData.product_id}">
            <input type="hidden" name="items[${itemCounter}][kode_produk]" value="${productData.kode_produk}">
            <input type="hidden" name="items[${itemCounter}][nama_produk]" value="${productData.nama_produk}">
            <input type="hidden" name="items[${itemCounter}][unit_name]" value="${productData.unit}">
            <input type="hidden" name="items[${itemCounter}][category_name]" value="${productData.kategori}">
            <span class="text-sm font-medium">${productData.nama_produk}</span>
        </td>
        <td>
            <span class="text-sm">${productData.unit}</span>
        </td>
        <td>
            <input type="number" name="items[${itemCounter}][qty]" id="qty_${itemCounter}" class="form-control text-xs" style="height: 36px; width: 70px;" value="1" min="1">
        </td>
        <td>
            <span class="text-xs" id="harga_display_${itemCounter}">${formatRupiahText(productData.harga)}</span>
            <input type="hidden" name="items[${itemCounter}][harga]" id="harga_${itemCounter}" value="${productData.harga}">
        </td>
        <td>
            <input type="number" name="items[${itemCounter}][diskon_persen]" id="diskon_persen_${itemCounter}" class="form-control text-xs" style="height: 36px; width: 60px;" value="0" min="0" max="100" step="0.1">
        </td>
        <td>
            <input type="number" name="items[${itemCounter}][diskon_nominal]" id="diskon_nominal_${itemCounter}" class="form-control text-xs" style="height: 36px; width: 100px;" value="0" min="0" step="1000">
        </td>
        <td>
            <span class="text-xs text-blue-700" id="total_display_${itemCounter}">${formatRupiahText(productData.harga)}</span>
            <input type="hidden" name="items[${itemCounter}][jumlah]" id="jumlah_${itemCounter}" value="${productData.harga}">
        </td>
        <td class="text-center">
            <div class="flex items-center gap-1">
                ${productData.kategori === 'main' ? `
                <button type="button" class="btn-view" style="padding: 6px;" onclick="openAccessoriesModal('${productData.product_id}', ${itemCounter})" title="Generate Aksesoris">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </button>
                ` : ''}
                <button type="button" class="btn-remove-item" style="padding: 6px;" onclick="removeItem(${itemCounter})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </td>
    `;
    tbody.appendChild(row);
    
    // Bind events untuk input
    bindItemEvents(itemCounter);
    
    // Panggil calculateItemTotal setelah row ditambahkan
    setTimeout(() => {
        calculateItemTotal(itemCounter);
        calculateTotals();
    }, 100);
}
function updateItemRow(rowId, productData) {
    const row = document.getElementById(`item-row-${rowId}`);
    if (row) {
        // Update hidden inputs
        row.querySelector(`input[name="items[${rowId}][product_id]"]`).value = productData.product_id;
        row.querySelector(`input[name="items[${rowId}][nama_produk]"]`).value = productData.nama_produk;

        // UPDATE UNIT_NAME
        const unitInput = row.querySelector(`input[name="items[${rowId}][unit_name]"]`);
        if (unitInput) {
            unitInput.value = productData.unit;
        }

        
        // Update display
        const cells = row.querySelectorAll('td');
        cells[1].querySelector('span').textContent = productData.nama_produk; // Nama produk
        cells[2].querySelector('span').textContent = productData.unit; // Satuan
        
        // Update harga input
        const hargaInput = row.querySelector(`#harga_${rowId}`);
        if (hargaInput) {
            hargaInput.value = productData.harga;
        }
        
        calculateItemTotal(rowId);
    }
}

// ============ ACCESSORIES FUNCTIONS ============
let currentMainRowId = null;
let selectedAccessories = new Set(); // Untuk menyimpan ID aksesoris yang dipilih

function closeAccessoriesModal() {
    const modal = document.getElementById('accessories-modal');
    if (modal) {
        modal.classList.remove('is-open');
    }
    currentMainRowId = null;
    if (selectedAccessories) {
        selectedAccessories.clear();
    }
}

function openAccessoriesModal(productId, rowId) {
    console.log('Opening accessories modal for product:', productId, 'row:', rowId);
    
    currentMainRowId = rowId;
    selectedAccessories.clear();
    updateSelectedCount();
    
    // Show loading state
    const accessoriesList = document.getElementById('accessories-list');
    const mainProductInfo = document.getElementById('main-product-info');
    const selectAllSection = document.getElementById('select-all-section');
    
    selectAllSection.style.display = 'none';
    accessoriesList.innerHTML = '<div style="text-align: center; padding: 40px;"><div class="spinner" style="border: 3px solid #f3f3f3; border-top: 3px solid #3498db; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto 10px;"></div><p style="color: #64748b;">Memuat data aksesoris...</p></div>';
    
    // Get product info from row
    const row = document.getElementById(`item-row-${rowId}`);
    if (row) {
        const productNama = row.querySelector(`input[name="items[${rowId}][nama_produk]"]`)?.value || '';
        mainProductInfo.innerHTML = `<strong>${productNama}</strong>`;
    }
    
    // Fetch accessories from server
    fetch(`/pipeline/api/products/${productId}/accessories`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        console.log('Accessories data received:', data);
        
        if (!data.success) {
            accessoriesList.innerHTML = `<div class="modal-empty">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>${data.message || 'Gagal mengambil data aksesoris'}</p>
            </div>`;
            return;
        }
        
        if (!data.data || data.data.length === 0) {
            accessoriesList.innerHTML = `<div class="modal-empty">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <p>Tidak ada aksesoris untuk produk ini</p>
            </div>`;
        } else {
            // Show select all section
            selectAllSection.style.display = 'flex';
            
            let html = '<div class="accessories-list">';
            data.data.forEach((acc, index) => {
                const accId = acc.id;
                const harga = acc.harga || 0;
                const unit = acc.unit || '-';
                
                html += `
                    <div class="accessory-item" data-accessory-id="${accId}">
                        <div class="accessory-info">
                            <div class="accessory-name">
                                <strong>${acc.kode_produk}</strong> - ${acc.nama_produk}
                            </div>
                            <div class="accessory-details">
                                <span>Tipe: ${acc.tipe_produk || '-'}</span>
                                <span>Satuan: ${unit}</span>
                            </div>
                            <div class="accessory-price">${formatRupiahText(harga)}</div>
                        </div>
                        <div class="accessory-actions">
                            <input type="checkbox" 
                                   class="accessory-checkbox" 
                                   id="acc-check-${accId}" 
                                   data-id="${accId}"
                                   data-kode="${acc.kode_produk}"
                                   data-nama="${acc.nama_produk}"
                                   data-tipe="${acc.tipe_produk}"
                                   data-harga="${harga}"
                                   data-unit="${unit}"
                                   data-qty="1"
                                   onchange="updateSelectedCount()"
                                   style="width: 18px; height: 18px; cursor: pointer; accent-color: #2563eb;">
                            <input type="number" 
                                   id="acc-qty-${accId}" 
                                   class="accessory-qty" 
                                   value="${acc.qty || 1}" 
                                   min="1"
                                   onchange="updateAccessoryQty(${accId})">
                            <button type="button" class="accessory-add-btn" onclick="addSingleAccessory(${accId})">
                                Tambah
                            </button>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            accessoriesList.innerHTML = html;
        }
        
        document.getElementById('accessories-modal').classList.add('is-open');
    })
    .catch(error => {
        console.error('Error fetching accessories:', error);
        accessoriesList.innerHTML = `<div class="modal-empty">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p>Gagal mengambil data aksesoris: ${error.message}</p>
        </div>`;
    });
}
function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.accessory-checkbox:checked');
    selectedAccessories.clear();
    
    checkboxes.forEach(cb => {
        selectedAccessories.add(cb.dataset.id);
    });
    
    document.getElementById('selected-count').textContent = selectedAccessories.size;
}

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('select-all-checkbox');
    const checkboxes = document.querySelectorAll('.accessory-checkbox');
    
    checkboxes.forEach(cb => {
        cb.checked = selectAllCheckbox.checked;
    });
    
    updateSelectedCount();
}

function updateAccessoryQty(accessoryId) {
    const qtyInput = document.getElementById(`acc-qty-${accessoryId}`);
    const checkbox = document.getElementById(`acc-check-${accessoryId}`);
    
    if (checkbox && qtyInput) {
        checkbox.dataset.qty = qtyInput.value;
    }
}

function addSingleAccessory(accessoryId) {
    const qtyInput = document.getElementById(`acc-qty-${accessoryId}`);
    const qty = qtyInput ? parseFloat(qtyInput.value) || 1 : 1;
    
    // Ambil nama aksesoris dari checkbox
    const checkbox = document.getElementById(`acc-check-${accessoryId}`);
    const accessoryName = checkbox ? checkbox.dataset.nama : 'Aksesoris';
    
    // Cek apakah aksesoris sudah ada
    const duplicateCheck = isProductExists(accessoryId);
    
    if (duplicateCheck.exists) {
        // Jika sudah ada, tambah quantity
        const existingRow = duplicateCheck.row;
        const qtyInput = existingRow.querySelector(`#qty_${duplicateCheck.rowId}`);
        if (qtyInput) {
            const currentQty = parseFloat(qtyInput.value) || 1;
            qtyInput.value = currentQty + qty;
            calculateItemTotal(duplicateCheck.rowId);
            alert(`Quantity "${accessoryName}" ditambahkan. Total sekarang: ${qtyInput.value}`);
            closeAccessoriesModal();
        }
        return;
    }
    
    // Jika belum ada, tambah row baru
    addAccessoryToItems(accessoryId, currentMainRowId, qty);
}

function addSelectedAccessories() {
    const checkboxes = document.querySelectorAll('.accessory-checkbox:checked');
    
    if (checkboxes.length === 0) {
        alert('Pilih minimal satu aksesoris!');
        return;
    }
    
    let addedCount = 0;
    let updatedCount = 0;
    
    checkboxes.forEach(cb => {
        const accessoryId = cb.dataset.id;
        const accessoryName = cb.dataset.nama;
        const qty = parseFloat(cb.dataset.qty) || 1;
        
        // Cek apakah aksesoris sudah ada
        const duplicateCheck = isProductExists(accessoryId);
        
        if (duplicateCheck.exists) {
            // Jika sudah ada, tambah quantity
            const existingRow = duplicateCheck.row;
            const qtyInput = existingRow.querySelector(`#qty_${duplicateCheck.rowId}`);
            if (qtyInput) {
                const currentQty = parseFloat(qtyInput.value) || 1;
                qtyInput.value = currentQty + qty;
                calculateItemTotal(duplicateCheck.rowId);
                updatedCount++;
            }
        } else {
            // Jika belum ada, tambah row baru
            addAccessoryToItems(accessoryId, currentMainRowId, qty, false);
            addedCount++;
        }
    });
    
    // Tampilkan ringkasan
    let message = '';
    if (addedCount > 0) {
        message += `${addedCount} aksesoris baru ditambahkan. `;
    }
    if (updatedCount > 0) {
        message += `${updatedCount} aksesoris yang sudah ada ditambah quantity-nya.`;
    }
    if (message) {
        alert(message);
    }
    
    // Close modal setelah semua ditambahkan
    closeAccessoriesModal();
}
function addAccessoryToItems(accessoryId, mainRowId, qty, closeAfterAdd = true) {
    console.log('Adding accessory:', accessoryId, 'qty:', qty, 'to main row:', mainRowId);
    
    // Cek apakah aksesoris sudah ada di daftar
    const duplicateCheck = isProductExists(accessoryId);
    
    if (duplicateCheck.exists) {
        // Jika aksesoris sudah ada, tambah quantity
        const existingRow = duplicateCheck.row;
        const qtyInput = existingRow.querySelector(`#qty_${duplicateCheck.rowId}`);
        if (qtyInput) {
            const currentQty = parseFloat(qtyInput.value) || 1;
            qtyInput.value = currentQty + qty;
            calculateItemTotal(duplicateCheck.rowId);
            
            // Tampilkan notifikasi
            alert(`Quantity aksesoris ditambahkan. Total sekarang: ${qtyInput.value}`);
        }
        
        if (closeAfterAdd) {
            closeAccessoriesModal();
        }
        return;
    }
    
    // Jika aksesoris belum ada, lanjutkan menambah row baru
    // Fetch accessory details
    fetch(`/pipeline/api/products/${accessoryId}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(result => {
        console.log('Accessory details received:', result);
        
        if (!result.success) {
            alert(result.message || 'Gagal mengambil data aksesoris');
            return;
        }
        
        const accessory = result.data;
        const harga = accessory.harga || 0;
        const unit = accessory.unit || '-';
        const total = harga * qty;
        
        // Add new item for accessory
        itemCounter++;
        const tbody = document.getElementById('items-body');
        if (!tbody) {
            console.error('Items body not found');
            return;
        }
        
        const row = document.createElement('tr');
        row.id = `item-row-${itemCounter}`;
        row.setAttribute('data-product-id', accessory.id);
        row.setAttribute('data-tipe', accessory.tipe_produk || 'aksesoris');
        row.setAttribute('data-main-row', mainRowId);
        
        row.innerHTML = `
            <td class="text-center">${itemCounter}</td>
            <td>
                <input type="hidden" name="items[${itemCounter}][product_id]" value="${accessory.id}">
                <input type="hidden" name="items[${itemCounter}][kode_produk]" value="${accessory.kode_produk || ''}">
                <input type="hidden" name="items[${itemCounter}][nama_produk]" value="${accessory.nama_produk || ''}">
                <input type="hidden" name="items[${itemCounter}][unit_name]" value="${unit}">
                <input type="hidden" name="items[${itemCounter}][category_name]" value="${accessory.kategori}">
                <span class="text-sm font-medium">${accessory.nama_produk || ''}</span>
                <span class="text-xs text-gray-500 block">(Aksesoris)</span>
            </td>
            <td>
                <span class="text-sm">${unit}</span>
            </td>
            <td>
                <input type="number" name="items[${itemCounter}][qty]" id="qty_${itemCounter}" class="form-control text-xs" style="height: 36px; width: 70px;" value="${qty}" min="1" onchange="calculateItemTotal(${itemCounter})">
            </td>
            <td>
                <span class="text-xs" id="harga_display_${itemCounter}">${formatRupiahText(harga)}</span>
                <input type="hidden" name="items[${itemCounter}][harga]" id="harga_${itemCounter}" value="${harga}">
            </td>
            <td>
                <input type="number" name="items[${itemCounter}][diskon_persen]" id="diskon_persen_${itemCounter}" class="form-control text-xs" style="height: 36px; width: 60px;" value="0" min="0" max="100" step="0.1" onchange="calculateItemTotal(${itemCounter})">
            </td>
            <td>
                <input type="number" name="items[${itemCounter}][diskon_nominal]" id="diskon_nominal_${itemCounter}" class="form-control text-xs" style="height: 36px; width: 100px;" value="0" min="0" step="1000" onchange="calculateItemTotal(${itemCounter})">
            </td>
            <td>
                <span class="text-xs text-blue-700" id="total_display_${itemCounter}">${formatRupiahText(total)}</span>
                <input type="hidden" name="items[${itemCounter}][jumlah]" id="jumlah_${itemCounter}" value="${total}">
            </td>
            <td class="text-center">
                <button type="button" class="btn-remove-item" style="padding: 6px;" onclick="removeItem(${itemCounter})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </td>
        `;
        tbody.appendChild(row);
        
        // Panggil calculateItemTotal setelah row ditambahkan
        setTimeout(() => {
            calculateItemTotal(itemCounter);
            calculateTotals();
        }, 100);
        
        if (closeAfterAdd) {
            closeAccessoriesModal();
        }
    })
    .catch(error => {
        console.error('Error fetching accessory:', error);
        alert('Gagal mengambil data aksesoris: ' + error.message);
    });
}
// Optional: Fungsi untuk search products via API (jika ingin lazy loading)
function searchProductsViaAPI() {
    const searchText = document.getElementById('modal-search').value;
    const filterType = document.getElementById('modal-filter').value;
    
    fetch(`/pipeline/api/products/search?search=${encodeURIComponent(searchText)}&type=${filterType}`)
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                updateProductList(result.data);
            }
        })
        .catch(error => console.error('Error searching products:', error));
}

function updateProductList(products) {
    const container = document.getElementById('product-list');
    let html = '';
    
    products.forEach(product => {
        html += `
            <div class="modal-product-row" data-kode="${product.kode_produk}" 
                 data-nama="${product.nama_produk}"
                 data-tipe="${product.tipe_produk}"
                 data-satuan="${product.unit}"
                 data-harga="${product.harga}"
                 data-id="${product.id}">
                <div>${product.kode_produk}</div>
                <div>${product.nama_produk}</div>
                <div>
                    ${getTypeBadge(product.tipe_produk)}
                </div>
                <div>${product.unit}</div>
                <div style="text-align: right;">Rp ${formatRupiahText(product.harga)}</div>
                <div style="text-align: center;">
                    <button type="button" class="btn-edit" style="padding: 4px 10px;" onclick="selectProductFromModal(this)">
                        Pilih
                    </button>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function getTypeBadge(tipe) {
    if (tipe === 'main') {
        return '<span class="badge badge-primary">Main</span>';
    } else if (tipe === 'aksesoris') {
        return '<span class="badge badge-success">Aksesoris</span>';
    } else if (tipe === 'jasa') {
        return '<span class="badge badge-warning">Jasa</span>';
    } else {
        return '<span class="badge badge-default">' + tipe + '</span>';
    }
}
// ============ CHECK DUPLICATE FUNCTIONS ============
function isProductExists(productId, excludeRowId = null) {
    const rows = document.querySelectorAll('#items-body tr');
    for (let row of rows) {
        // Ambil product_id dari row
        const rowProductId = row.querySelector('input[name$="[product_id]"]')?.value;
        
        // Skip row yang sedang diedit jika ada excludeRowId
        if (excludeRowId && row.id === `item-row-${excludeRowId}`) {
            continue;
        }
        
        if (rowProductId == productId) {
            return {
                exists: true,
                rowId: row.id.replace('item-row-', ''),
                row: row
            };
        }
    }
    return { exists: false };
}

function showDuplicateAlert(productName) {
    alert(`Produk "${productName}" sudah ada dalam daftar. Tidak boleh menambahkan produk yang sama!`);
}

// Tambahkan fungsi untuk mengikat event listener ke input
function bindItemEvents(rowId) {
    const qtyInput = document.getElementById(`qty_${rowId}`);
    const diskonPersenInput = document.getElementById(`diskon_persen_${rowId}`);
    const diskonNominalInput = document.getElementById(`diskon_nominal_${rowId}`);
    
    if (qtyInput) {
        qtyInput.addEventListener('change', function() {
            calculateItemTotal(rowId);
        });
    }
    
    if (diskonPersenInput) {
        diskonPersenInput.addEventListener('input', function() {
            // Saat diskon persen diubah, hitung ulang dan update diskon nominal
            calculateItemTotal(rowId);
        });
    }
    
    if (diskonNominalInput) {
        diskonNominalInput.addEventListener('input', function() {
            // Saat diskon nominal diubah, reset diskon persen ke 0
            if (diskonPersenInput) {
                diskonPersenInput.value = 0;
            }
            calculateItemTotal(rowId);
        });
    }
}
// ============ ACTIVITY MANAGEMENT FUNCTIONS ============
let activityCounter = 0;
let activityList = [];

function openActivityModal() {
    // Reset form
    document.getElementById('activity_tanggal').value = new Date().toISOString().slice(0, 10);
      document.getElementById('activity_customer').value = '';  // Reset customer
    document.getElementById('activity_type_visit').value = '';
    document.getElementById('activity_subject').value = '';
    document.getElementById('activity_result').value = '';
    document.getElementById('activity_stage').value = '';
    document.getElementById('activity_pf').value = '';
    // document.getElementById('activity_user').value = '';
    
    // Buka modal
    document.getElementById('activity-modal').classList.add('is-open');
}

function closeActivityModal() {
    document.getElementById('activity-modal').classList.remove('is-open');
}

function saveActivity() {
    // Ambil nilai dari form
    const customerId = document.getElementById('activity_customer').value;
    const customerName = document.getElementById('activity_customer').options[document.getElementById('activity_customer').selectedIndex]?.text;
    const tanggal = document.getElementById('activity_tanggal').value;
    const typeVisitSelect = document.getElementById('activity_type_visit');
    const typeVisitId = typeVisitSelect.value;
    const typeVisitName = typeVisitSelect.options[typeVisitSelect.selectedIndex]?.text;
    const subject = document.getElementById('activity_subject').value.trim();
    const result = document.getElementById('activity_result').value.trim();
    const stageSelect = document.getElementById('activity_stage');
    const stageValue = stageSelect.value;
    const selectedPf = document.getElementById('activity_pf');
    const pfValue = selectedPf.value;
    
    // Validasi
    if (!customerId) {
        alert('Pilih customer terlebih dahulu!');
        return;
    }
    
    if (!tanggal) {
        alert('Pilih tanggal terlebih dahulu!');
        return;
    }
    
    if (!typeVisitId) {
        alert('Pilih type visit terlebih dahulu!');
        return;
    }
    
    if (!subject) {
        alert('Isi subject terlebih dahulu!');
        return;
    }
    
    // Tambah ke list
    activityCounter++;
    
    const activityData = {
        id: activityCounter,
        customer_id: customerId,
        customer_name: customerName,
        tanggal: tanggal,
        type_visit_id: typeVisitId,
        type_visit_name: typeVisitName,
        subject: subject,
        result: result,
        stage: stageValue,
        pf: pfValue,            // simpan ID PF
    };
    
    activityList.push(activityData);
    
    // Render ulang tabel
    renderActivitiesTable();
    
    // Tutup modal
    closeActivityModal();
}
function renderActivitiesTable() {
    const tbody = document.getElementById('activities-body');
    if (!tbody) return;
    
    let html = '';
    
    activityList.forEach((activity, index) => {
        const no = index + 1;
        
        // Ambil nama stage berdasarkan ID dari data stages yang sudah di-load
        let stageBadgeClass = '';
        let stageDisplay = '';
        let stagePercent = '';
        
        if (activity.stage && activity.stage !== '') {
            // Cari stage berdasarkan ID dari activity.stage (yang sekarang adalah ID)
            const stageData = stagesData.find(s => s.id == activity.stage);
            
            if (stageData) {
                stageDisplay = `${stageData.stage_name}`;
                stagePercent = stageData.stage_percent;
                
                // Tentukan badge class berdasarkan persentase atau nama stage
                if (stageData.stage_percent === 100 || stageData.stage_name === 'Win') {
                    stageBadgeClass = 'badge-success';
                } else if (stageData.stage_percent === 0 || stageData.stage_name === 'Lose') {
                    stageBadgeClass = 'badge-danger';
                } else if (stageData.stage_percent >= 60) {
                    stageBadgeClass = 'badge-info';
                } else if (stageData.stage_percent >= 30) {
                    stageBadgeClass = 'badge-warning';
                } else {
                    stageBadgeClass = 'badge-primary';
                }
            } else {
                stageDisplay = activity.stage; // fallback ke ID jika tidak ditemukan
                stageBadgeClass = 'badge-default';
            }
        } else {
            stageDisplay = '-';
            stageBadgeClass = 'badge-default';
        }

        if (activity.pf) {
            const pfData = pfsData.find(p => p.id == activity.pf);
            if (pfData) {
                pfDisplay = `${pfData.pf_name} (${pfData.pf_percent}%)`;
            }
        }
        
        html += `
            <tr id="activity-row-${activity.id}">
                <td class="text-center">${no}</td>
                <td class="text-center">${formatDate(activity.tanggal)}</td>
                <td class="font-medium">${escapeHtml(activity.customer_name || '-')}</td>
                <td>
                    <span class="badge badge-primary">${escapeHtml(activity.type_visit_name)}</span>
                </td>
                <td class="font-medium">${escapeHtml(activity.subject)}</td>
                <td class="text-sm text-gray-600">${escapeHtml(activity.result) || '-'}</td>
                <td class="text-center">
                    ${activity.stage ? `<span class="badge ${stageBadgeClass}" data-percent="${stagePercent}">${stageDisplay}</span>` : '-'}
                </td>
                <td class="text-center">${pfDisplay || '-'}</td>
                <td class="text-center">
                    <input type="hidden" name="activities[${activity.id}][customer_id]" value="${activity.customer_id}">
                    <input type="hidden" name="activities[${activity.id}][tanggal]" value="${activity.tanggal}">
                    <input type="hidden" name="activities[${activity.id}][type_visit_id]" value="${activity.type_visit_id}">
                    <input type="hidden" name="activities[${activity.id}][subject]" value="${escapeHtml(activity.subject)}">
                    <input type="hidden" name="activities[${activity.id}][result]" value="${escapeHtml(activity.result)}">
                    <input type="hidden" name="activities[${activity.id}][stage]" value="${activity.stage}">
                   <input type="hidden" name="activities[${activity.id}][pf]" value="${activity.pf}">
                    <button type="button" class="btn-remove-item" onclick="removeActivity(${activity.id})">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </td>
            </tr>
        `;
    });
    
    if (activityList.length === 0) {
        html = `
            <tr>
                <td colspan="9" class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p>Belum ada aktivitas yang ditambahkan</p>
                </td>
            </tr>
        `;
    }
    
    tbody.innerHTML = html;
}

function removeActivity(activityId) {
    if (confirm('Hapus aktivitas ini?')) {
        const index = activityList.findIndex(a => a.id === activityId);
        if (index > -1) {
            activityList.splice(index, 1);
        }
        renderActivitiesTable();
    }
}

function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ============ BCI FUNCTIONS ============
function updateBciStatus() {
    console.log('updateBciStatus dipanggil');
    
    const select = document.getElementById('bci_id');
    console.log('select element:', select);
    
    const statusDisplay = document.getElementById('bci_status_display');
    console.log('statusDisplay element:', statusDisplay);
    
    if (!select || !statusDisplay) {
        console.log('Element tidak ditemukan');
        return;
    }
    
    const selectedOption = select.options[select.selectedIndex];
    console.log('selectedOption:', selectedOption);
    console.log('selectedOption value:', selectedOption?.value);
    
    if (selectedOption && selectedOption.value) {
        const stage = selectedOption.dataset.stage || '';
        const status = selectedOption.dataset.status || '';
        const warna = selectedOption.dataset.warna || '#3b82f6';
        
        console.log('stage:', stage, 'status:', status, 'warna:', warna);
        
        statusDisplay.value = status + (stage ? ' (' + stage + '%)' : '');
        statusDisplay.style.backgroundColor = warna + '20';
        statusDisplay.style.borderColor = warna;
        
        console.log('statusDisplay value diubah menjadi:', statusDisplay.value);
    } else {
        statusDisplay.value = '';
        statusDisplay.style.backgroundColor = '';
        statusDisplay.style.borderColor = '';
        console.log('statusDisplay dikosongkan');
    }
}


// PASTIKAN INI DI LUAR DOMContentLoaded
// Hapus onchange dari HTML, pakai event listener saja
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded');
    const projectTypeSelect = document.getElementById('projectreg_type');
    const bciSection = document.getElementById('bci-information-section');
    const bciIdCode = document.getElementById('bci_id_code');
    const bciId = document.getElementById('bci_id');
    const bciStatusDisplay = document.getElementById('bci_status_display');
    
    function toggleBCISection() {
        if (projectTypeSelect && bciSection) {
            if (projectTypeSelect.value === 'B') {
                // Tampilkan BCI section
                bciSection.style.display = 'block';
                
                // Set required attribute untuk field BCI
                if (bciIdCode) bciIdCode.setAttribute('required', 'required');
                if (bciId) bciId.setAttribute('required', 'required');
                
            } else {
                // Sembunyikan BCI section
                bciSection.style.display = 'none';
                
                // Hapus required attribute untuk field BCI
                if (bciIdCode) bciIdCode.removeAttribute('required');
                if (bciId) bciId.removeAttribute('required');
                
                // Kosongkan nilai field BCI
                if (bciIdCode) bciIdCode.value = '';
                if (bciId) bciId.value = '';
                if (bciStatusDisplay) bciStatusDisplay.value = '';
            }
        }
    }
    
    // Panggil saat halaman dimuat
    toggleBCISection();
    
    // Tambahkan event listener saat select berubah
    if (projectTypeSelect) {
        projectTypeSelect.addEventListener('change', toggleBCISection);
    }
    
    // Panggil untuk old value
    updateBciStatus();
    
    // Tambahkan event listener ke select
    const bciSelect = document.getElementById('bci_id');
    if (bciSelect) {
        bciSelect.addEventListener('change', function(e) {
            console.log('Event change triggered');
            updateBciStatus();
        });
        console.log('Event listener added');
    } else {
        console.log('bciSelect tidak ditemukan');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const sbuSelect = document.getElementById('sbu_id');
    const partnerSelect = document.getElementById('partner_id');
    const pipelineCodeInput = document.getElementById('pipeline_code');
    
    // Fungsi untuk mengambil partner berdasarkan SBU
    function loadPartners(sbuId) {
        if (!sbuId) {
            partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
            return;
        }
        
        partnerSelect.innerHTML = '<option value="">Loading...</option>';
        
        fetch(`/admin/ajax/partners-by-sbu/${sbuId}`)
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                
                if (data.length === 0) {
                    partnerSelect.innerHTML = '<option value="">Tidak ada partner</option>';
                } else {
                    data.forEach(partner => {
                         let kodePartner = partner.kode_partner || '';
                    let kode5Digit = kodePartner.substring(0, 5);

                        partnerSelect.innerHTML += `
                            <option value="${partner.id}" data-kabupaten="${partner.kabupaten_id || ''}">
                                ${kode5Digit} -  ${partner.nama_perusahaan}
                            </option>
                        `;
                    });
                }
            })
            .catch(err => {
                console.error('Error loading partners:', err);
                partnerSelect.innerHTML = '<option value="">Gagal load partner</option>';
            });
    }
    
    // Fungsi untuk generate pipeline code
    function generatePipelineCode(partnerId) {
        if (!partnerId) {
            pipelineCodeInput.value = '';
            return;
        }
        
        fetch(`/admin/ajax/generate-pipeline-code-admin/${partnerId}`)
            .then(res => res.json())
            .then(data => {
                if (data.pipeline_code) {
                    pipelineCodeInput.value = data.pipeline_code;
                }
            })
            .catch(err => {
                console.error('Error generating pipeline code:', err);
            });
    }
    
    // Event listener untuk SBU change
    if (sbuSelect) {
        sbuSelect.addEventListener('change', function() {
            loadPartners(this.value);
            partnerSelect.value = '';
            pipelineCodeInput.value = '';
        });
    }
    
    // Event listener untuk Partner change
    if (partnerSelect) {
        partnerSelect.addEventListener('change', function() {
            generatePipelineCode(this.value);
        });
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const wilayahSelect = document.getElementById('wilayah-select');
    const partnerWilayahSelect = document.getElementById('partner_wilayah_id');
    const partnerLoading = document.getElementById('partner-wilayah-loading');
    const partnerInfo = document.getElementById('partner-wilayah-info');
    
    // Fungsi untuk cek partner berdasarkan kode wilayah
    function checkPartnerByWilayah(kodeWilayah) {
        if (!kodeWilayah) {
            partnerWilayahSelect.innerHTML = '<option value="">-- Pilih Wilayah Terlebih Dahulu --</option>';
            partnerWilayahSelect.disabled = true;
            partnerInfo.innerHTML = '';
            return;
        }
        
        // Tampilkan loading
        partnerLoading.classList.remove('hidden');
        partnerWilayahSelect.disabled = true;
        partnerInfo.innerHTML = '';
        
        // Ambil kode wilayah (format: 11.01)
        // Kode partner biasanya menggunakan format yang sama atau 2 digit pertama
        fetch(`/sbu/ajax/check-partner-by-wilayah/${kodeWilayah}`)
            .then(res => res.json())
            .then(data => {
                partnerLoading.classList.add('hidden');
                
                if (data.exists) {
                    // Ada partner, tampilkan dropdown
                    partnerWilayahSelect.disabled = false;
                    partnerWilayahSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                    
                    data.partners.forEach(partner => {
                        const selected = (partner.id == '{{ old('partner_wilayah_id') }}') ? 'selected' : '';
                        partnerWilayahSelect.innerHTML += `
                            <option value="${partner.id}" ${selected}>
                                ${partner.nama_perusahaan} (${partner.kode_partner})
                            </option>
                        `;
                    });
                    
                    partnerInfo.innerHTML = `<span class="text-green-600">✓ Ditemukan ${data.partners.length} partner di wilayah ini</span>`;
                } else {
                    // Tidak ada partner
                    partnerWilayahSelect.innerHTML = '<option value="">-- Tidak Ada Partner di Wilayah Ini --</option>';
                    partnerWilayahSelect.disabled = true;
                    partnerInfo.innerHTML = `<span class="text-orange-500">⚠️ Belum ada partner terdaftar di wilayah ini</span>`;
                }
            })
            .catch(err => {
                console.error('Error checking partner:', err);
                partnerLoading.classList.add('hidden');
                partnerWilayahSelect.innerHTML = '<option value="">-- Error Memeriksa Partner --</option>';
                partnerWilayahSelect.disabled = true;
                partnerInfo.innerHTML = `<span class="text-red-500">❌ Gagal memeriksa partner</span>`;
            });
    }
    
    // Event listener untuk perubahan wilayah
    if (wilayahSelect) {
        wilayahSelect.addEventListener('change', function() {
            checkPartnerByWilayah(this.value);
        });
        
        // Jika ada old value, cek langsung
        @if(old('kode_wilayah_id'))
            checkPartnerByWilayah('{{ old('kode_wilayah_id') }}');
        @endif
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('suggested_product')) {
        new TomSelect('#suggested_product', {
            maxItems: null,
            placeholder: 'Pilih produk yang disarankan...',
            closeAfterSelect: false,
            plugins: ['remove_button'],
            create: false
        });
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const partnerSelect = document.getElementById('partner_id');
     if (partnerSelect) {
        partnerSelect.addEventListener('change', function() {
            loadStakeholdersByPartner(this.value);
        });
    }
    const stakeholderSelect = document.getElementById('stakeholder_select');
    
    // Fungsi untuk load stakeholder berdasarkan partner
   async function loadStakeholdersByPartner(partnerId) {
    const stakeholderSelect = document.getElementById('stakeholder_select');
    if (!stakeholderSelect) return;
    
    if (!partnerId) {
        stakeholderSelect.innerHTML = '<option value="">-- Pilih Partner Terlebih Dahulu --</option>';
        return;
    }
    
    stakeholderSelect.innerHTML = '<option value="">Loading...</option>';
    
    try {
        const response = await fetch(`/ajax/stakeholders-by-partner/${partnerId}`);
        const data = await response.json();
        
        stakeholderSelect.innerHTML = '<option value="">-- Pilih Stakeholder --</option>';
        
        if (data.length === 0) {
            stakeholderSelect.innerHTML = '<option value="">Tidak ada stakeholder</option>';
        } else {
            data.forEach(stakeholder => {
                stakeholderSelect.innerHTML += `
                    <option value="${stakeholder.id}" 
                            data-nama="${stakeholder.nama_perusahaan}"
                            data-pic="${stakeholder.pic || '-'}"
                            data-type="${stakeholder.type || '-'}"
                            data-partner="${stakeholder.partner}"
                             data-kelompok="${stakeholder.kelompok || ''}"
                            data-sbu="${stakeholder.sbu}"
                            data-wilayah="${stakeholder.wilayah}">
                        ${stakeholder.nama_perusahaan} (${stakeholder.type || '-'})
                    </option>
                `;
            });
        }
    } catch (err) {
        console.error('Error loading stakeholders:', err);
        stakeholderSelect.innerHTML = '<option value="">Gagal load stakeholder</option>';
    }
}
    
    // Event listener untuk partner change
    if (partnerSelect) {
        partnerSelect.addEventListener('change', function() {
            loadStakeholdersByPartner(this.value);
        });
        
        // Jika ada old value, load stakeholder
        @if(old('partner_id'))
            loadStakeholdersByPartner('{{ old('partner_id') }}');
        @endif
    }
});
function getStakeholdersFromTable() {
    const stakeholders = [];
    const rows = document.querySelectorAll('#stakeholders-body tr');
    
    rows.forEach(row => {
        const custIdInput = row.querySelector('input[name*="[cust_id]"]');
        if (custIdInput) {
            const custId = custIdInput.value;
            const cells = row.querySelectorAll('.stakeholder-text');
            
            stakeholders.push({
                id: custId,
                nama_perusahaan: cells[0]?.textContent || '',
                pic: cells[1]?.textContent || ''
            });
        }
    });
    
    return stakeholders;
}

// Function untuk update dropdown customer
function updateCustomerDropdown() {
    const customerSelect = document.getElementById('activity_customer');
    if (!customerSelect) return;
    
    customerSelect.innerHTML = '<option value="">-- Pilih Customer --</option>';
    
    const stakeholders = getStakeholdersFromTable();
    
    stakeholders.forEach(stakeholder => {
        const option = document.createElement('option');
        option.value = stakeholder.id;
        option.textContent = `${stakeholder.nama_perusahaan} - ${stakeholder.pic}`;
        customerSelect.appendChild(option);
    });
}

// LANGSUNG LOAD STAKEHOLDER UNTUK PARTNER
const userRole = '{{ auth()->user()->role }}';

if (userRole !== 'admin_pusat' && userRole !== '') {
    const stakeholderSelect = document.getElementById('stakeholder_select');
    if (stakeholderSelect) {
        fetch('/get-stakeholders-by-user')
            .then(res => res.json())
            .then(data => {
                if (data.length === 0) {
                    stakeholderSelect.innerHTML = '<option value="">Tidak ada stakeholder</option>';
                } else {
                    stakeholderSelect.innerHTML = '<option value="">-- Pilih Stakeholder --</option>';
                    data.forEach(stake => {
                        stakeholderSelect.innerHTML += `<option value="${stake.id}" 
                            data-nama="${stake.company_name}"
                            data-pic="${stake.customer_name}"
                            data-type="${stake.type_name}"
                            data-partner="${stake.partner_name} (${stake.partner_kode})"
                            data-sbu="${stake.sbu_name}"
                            data-wilayah="${stake.wilayah}">
                            ${stake.company_name} - ${stake.customer_name} ( ${stake.type_name} )
                        </option>`;
                    });
                }
            })
            .catch(err => {
                console.error('Error:', err);
                stakeholderSelect.innerHTML = '<option value="">Gagal load data</option>';
            });
    }
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const partnerSelect = document.getElementById('partner_id');
    const wilayahSelect = document.getElementById('wilayah-select');
    
    // Hanya untuk admin pusat
    if (partnerSelect && wilayahSelect) {
        partnerSelect.addEventListener('change', function() {
            const partnerId = this.value;
            
            if (!partnerId) {
                wilayahSelect.innerHTML = '<option value="">-- Pilih Partner Terlebih Dahulu --</option>';
                wilayahSelect.disabled = true;
                return;
            }
            
            // Fetch wilayah dari partner yang dipilih
            fetch(`/admin/ajax/get-wilayah-by-partner/${partnerId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.wilayah) {
                        wilayahSelect.innerHTML = `<option value="${data.wilayah.id}" selected>${data.wilayah.display_name}</option>`;
                        wilayahSelect.disabled = false;
                    } else {
                        wilayahSelect.innerHTML = '<option value="">-- Wilayah Tidak Ditemukan --</option>';
                        wilayahSelect.disabled = true;
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    wilayahSelect.innerHTML = '<option value="">-- Error Load Wilayah --</option>';
                    wilayahSelect.disabled = true;
                });
        });
        
        // Trigger jika sudah ada partner yang terpilih (old value)
        if (partnerSelect.value) {
            partnerSelect.dispatchEvent(new Event('change'));
        }
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('multiSelectContainer');
    const trigger = document.getElementById('multiSelectTrigger');
    const dropdown = document.getElementById('multiSelectDropdown');
    const originalSelect = document.getElementById('suggested_product_original');
    const tagsContainer = document.getElementById('multiSelectTags');
    const optionsContainer = document.getElementById('multiSelectOptions');
    const searchInput = document.getElementById('multiSelectSearch');
    
    let selectedValues = new Set();
    
    // Load initial values
    function loadInitialValues() {
        for (let i = 0; i < originalSelect.options.length; i++) {
            if (originalSelect.options[i].selected) {
                selectedValues.add(originalSelect.options[i].value);
            }
        }
        renderTags();
        updateCheckboxes();
    }
    
    // Render tags
    function renderTags() {
        tagsContainer.innerHTML = '';
        
        selectedValues.forEach(value => {
            const tag = document.createElement('span');
            tag.className = 'multi-select-tag';
            tag.innerHTML = `
                ${escapeHtml(value)}
                <span class="multi-select-tag-remove" data-value="${escapeHtml(value)}">×</span>
            `;
            tagsContainer.appendChild(tag);
        });
        
        // Add remove event
        document.querySelectorAll('.multi-select-tag-remove').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const value = this.getAttribute('data-value');
                selectedValues.delete(value);
                renderTags();
                updateCheckboxes();
                updateOriginalSelect();
            });
        });
    }
    
    // Update checkboxes
    function updateCheckboxes() {
        document.querySelectorAll('.multi-select-checkbox').forEach(checkbox => {
            checkbox.checked = selectedValues.has(checkbox.value);
        });
    }
    
    // Update original select
    function updateOriginalSelect() {
        for (let i = 0; i < originalSelect.options.length; i++) {
            originalSelect.options[i].selected = selectedValues.has(originalSelect.options[i].value);
        }
    }
    
    // Toggle dropdown
    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdown.classList.toggle('show');
        trigger.classList.toggle('active');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!container.contains(e.target)) {
            dropdown.classList.remove('show');
            trigger.classList.remove('active');
        }
    });
    
    // Select option
    optionsContainer.addEventListener('click', function(e) {
        const option = e.target.closest('.multi-select-option');
        if (option) {
            const checkbox = option.querySelector('.multi-select-checkbox');
            const value = checkbox.value;
            
            if (selectedValues.has(value)) {
                selectedValues.delete(value);
            } else {
                selectedValues.add(value);
            }
            
            renderTags();
            updateCheckboxes();
            updateOriginalSelect();
        }
    });
    
    // Search filter
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('.multi-select-option').forEach(option => {
                const text = option.textContent.toLowerCase();
                option.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    loadInitialValues();
});
// Global variable untuk menyimpan data customer yang sudah ada
let customersData = [];


// ============ MODAL TAMBAH CUSTOMER ============

// Variabel untuk menyimpan tipe stakeholder yang sedang dipilih
let selectedStakeholderType = '';

// Buka modal tambah customer
function openAddCustomerModal() {
    // Tutup modal pilih customer dulu
    closeModalPilihCustomer();
    
    // 🔥 SIMPAN TIPE YANG SEDANG DIPILIH (owner/arsitek/kontraktor) 🔥
    selectedStakeholderType = currentTableTarget;
    
    const modal = document.getElementById('customerModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Reset form
        const form = document.getElementById('customerForm');
        if (form) form.reset();
        
        // Isi info partner yang sudah dipilih
        const partnerDisplay = document.getElementById('customer_partner_display');
        const partnerHidden = document.getElementById('customer_partner');
        
        if (window.selectedPartnerData) {
            const displayText = `${window.selectedPartnerData.kode_partner || ''} - ${window.selectedPartnerData.nama_perusahaan}`;
            partnerDisplay.value = displayText;
            partnerHidden.value = window.selectedPartnerId;
        } else {
            partnerDisplay.value = 'Belum pilih partner';
            partnerHidden.value = '';
        }
        
        // 🔥 FILTER TYPE CUSTOMER BERDASARKAN KELOMPOK 🔥
        filterCustomerTypeByKelompok(selectedStakeholderType);
    }
}

// Fungsi untuk filter type customer berdasarkan kelompok
function filterCustomerTypeByKelompok(kelompok) {
    const typeSelect = document.getElementById('customer_type');
    if (!typeSelect) return;
    
    // Mapping stakeholder type ke kelompok
    let targetKelompok = '';
    if (kelompok === 'owner') {
        targetKelompok = 'owner';
    } else if (kelompok === 'arsitek') {
        targetKelompok = 'arsitek';
    } else if (kelompok === 'kontraktor') {
        targetKelompok = 'contractor';
    }
    
    // Simpan original options jika belum
    if (!typeSelect.__originalOptions) {
        typeSelect.__originalOptions = [];
        const options = typeSelect.querySelectorAll('option');
        options.forEach(opt => {
            if (opt.value) {
                typeSelect.__originalOptions.push({
                    value: opt.value,
                    text: opt.text,
                    kelompok: opt.getAttribute('data-kelompok') || ''
                });
            }
        });
    }
    
    // Reset dropdown
    typeSelect.innerHTML = '<option value="">Pilih Type Customer</option>';
    
    // Filter berdasarkan kelompok
    let hasOptions = false;
    typeSelect.__originalOptions.forEach(opt => {
        if (opt.value && (!targetKelompok || opt.kelompok === targetKelompok)) {
            const option = document.createElement('option');
            option.value = opt.value;
            option.textContent = opt.text;
            option.setAttribute('data-kelompok', opt.kelompok);
            typeSelect.appendChild(option);
            hasOptions = true;
        }
    });
    
    if (!hasOptions && targetKelompok) {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = '-- Tidak ada tipe untuk kelompok ini --';
        option.disabled = true;
        typeSelect.appendChild(option);
    }
    
    typeSelect.disabled = false;
}

// Tutup modal tambah customer
function closeCustomerModal() {
    const modal = document.getElementById('customerModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Alias untuk closeCustomerModal
function closeAddCustomerModal() {
    closeCustomerModal();
}

// Format NPWP otomatis
function formatNPWP(input) {
    let value = input.value.replace(/[^\d]/g, '');
    
    if (value.length > 15) {
        value = value.substring(0, 15);
    }
    
    if (value.length >= 2) {
        value = value.substring(0, 2) + '.' + value.substring(2);
    }
    if (value.length >= 6) {
        value = value.substring(0, 6) + '.' + value.substring(6);
    }
    if (value.length >= 9) {
        value = value.substring(0, 9) + '.' + value.substring(9);
    }
    if (value.length >= 11) {
        value = value.substring(0, 11) + '-' + value.substring(11);
    }
    if (value.length >= 15) {
        value = value.substring(0, 15) + '.' + value.substring(15);
    }
    
    input.value = value;
}

// Event listener untuk format NPWP
document.addEventListener('DOMContentLoaded', function() {
    const npwpInput = document.getElementById('customer_npwp');
    if (npwpInput) {
        npwpInput.addEventListener('input', function() {
            formatNPWP(this);
        });
    }
});

// Simpan customer (versi SBU)
async function saveCustomer(event) {
    if (event) event.preventDefault();
    
    // Ambil nilai dari form
    const companyName = document.getElementById('customer_name')?.value;
    const customerName = document.getElementById('customer_pic')?.value;
     const tglLahir = document.getElementById('tgl_lahir')?.value;
    const customerTypeId = document.getElementById('customer_type')?.value;
    const npwp = document.getElementById('customer_npwp')?.value;
    const email = document.getElementById('customer_email')?.value;
    const phone = document.getElementById('customer_phone')?.value;
    const address = document.getElementById('customer_address')?.value;
    
    // Ambil dari hidden input (sudah terisi dari modal awal)
    const partnerId = document.getElementById('customer_partner')?.value;
    const sbuKoordinatorId = document.getElementById('customer_sbu')?.value;
    
    // Ambil nama partner dari window.selectedPartnerData
    const partnerName = window.selectedPartnerData?.nama_perusahaan || '-';
    const partnerCode = window.selectedPartnerData?.kode_partner || '';
    
    // Ambil nama SBU dari modal awal
    const sbuName = document.getElementById('modal_sbu_info')?.value || '-';
    
    // Ambil type name dari select
    const typeSelect = document.getElementById('customer_type');
    const selectedOption = typeSelect?.options[typeSelect.selectedIndex];
    const typeName = selectedOption ? (selectedOption.text || '-') : '-';
    
    // Validasi
    if (!companyName) {
        alert('Nama Perusahaan wajib diisi!');
        return;
    }
    if (!customerName) {
        alert('Nama PIC wajib diisi!');
        return;
    }
    if (!customerTypeId) {
        alert('Pilih Type Customer!');
        return;
    }
    if (!partnerId) {
        alert('Partner tidak valid! Silakan pilih partner terlebih dahulu.');
        return;
    }
    
    console.log('Data yang akan dikirim:', {
        companyName, customerName, customerTypeId, partnerId, sbuKoordinatorId,
        partnerName, sbuName, typeName
    });
    
    // Siapkan data
    const formData = new FormData();
    formData.append('company_name', companyName);
    formData.append('customer_name', customerName);
    formData.append('tgl_lahir', tglLahir);
    formData.append('customer_type_id', customerTypeId);
    formData.append('partner_id', partnerId);
    formData.append('sbu_koordinator_id', sbuKoordinatorId || '');
    formData.append('npwp', npwp || '');
    formData.append('email', email || '');
    formData.append('phone', phone || '');
    formData.append('address', address || '');
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    if (csrfToken) formData.append('_token', csrfToken);
    
    const saveBtn = document.querySelector('#customerModal .btn-primary');
    const originalText = saveBtn?.innerHTML;
    if (saveBtn) {
        saveBtn.innerHTML = 'Menyimpan...';
        saveBtn.disabled = true;
    }
    
    try {
        const response = await fetch('/customers/ajax-store', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken || '',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        const result = await response.json();
        
        console.log('Response:', result);
        
     if (response.ok && result.success) {
    const customer = result.customer;
    
    if (!customer || !customer.id) {
        throw new Error('Data customer tidak lengkap');
    }
    
    const wilayahName = result.wilayah_formatted || '-';
    
    // 🔥 TAMBAHKAN ID CUSTOMER BARU KE ARRAY 🔥
    if (!window.newlyAddedCustomers) {
        window.newlyAddedCustomers = [];
    }
    window.newlyAddedCustomers.push(customer.id);
    
    // 🔥 BUAT OBJEK CUSTOMER BARU 🔥
    const newCustomer = {
        id: customer.id,
        nama_perusahaan: customer.company_name || companyName,
        pic: customer.customer_name || customerName,
        type: typeName,
        kelompok: result.customer_kelompok || '',
        partner: `${partnerCode} - ${partnerName}`,
        sbu: sbuName,
        wilayah: wilayahName
    };
    
    // Tambahkan ke customerData array
    if (typeof customerData !== 'undefined' && customerData) {
        customerData.push(newCustomer);
    } else {
        window.customerData = [newCustomer];
    }
    
    // 🔥 TUTUP MODAL TAMBAH CUSTOMER 🔥
    closeCustomerModal();
    
    // 🔥 BUKA KEMBALI MODAL PILIH CUSTOMER 🔥
    const modal = document.getElementById('modalPilihCustomer');
    if (modal && modal.classList.contains('is-open')) {
        // Jika modal sedang terbuka, langsung render ulang
        renderCustomerModal();
    } else {
        // Jika modal tertutup, buka
        openModalPilihCustomer();
    }
    
    showNotification('Customer berhasil ditambahkan!', 'success');
} else {
            throw new Error(result.message || 'Gagal menyimpan');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Gagal menyimpan customer', 'error');
    } finally {
        if (saveBtn) {
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
        }
    }
}
// Fungsi notifikasi (tanpa alert)
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    const colors = {
        success: '#10b981',
        error: '#ef4444',
        info: '#3b82f6'
    };
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        color: white;
        z-index: 9999;
        background: ${colors[type] || '#3b82f6'};
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideInRight 0.3s ease-out;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}
</script>

<script>
// ============ WILAYAH MODAL MANAGEMENT (SIMPLIFIED) ============

// Hanya satu class untuk searchable select
class SimpleSearchableSelect {
    constructor(container, options) {
        this.container = container;
        this.options = options;
        this.selectedValue = null;
        this.allOptions = [];
        this.filteredOptions = [];
        this.init();
    }
    
    init() {
        this.trigger = this.container.querySelector('.searchable-select-trigger');
        this.placeholder = this.trigger.querySelector('.searchable-select-placeholder');
        this.dropdown = this.container.querySelector('.searchable-select-dropdown');
        this.searchInput = this.container.querySelector('.searchable-select-search-input');
        this.optionsContainer = this.container.querySelector('.searchable-select-options');
        
        // Bind events
        this.trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            this.toggleDropdown();
        });
        
        if (this.searchInput) {
            this.searchInput.addEventListener('input', () => this.filterOptions());
        }
        
        // Close when clicking outside
        document.addEventListener('click', (e) => {
            if (!this.container.contains(e.target)) {
                this.closeDropdown();
            }
        });
    }
    
    toggleDropdown() {
        if (this.allOptions.length === 0) return;
        this.dropdown.classList.toggle('show');
        this.trigger.classList.toggle('active');
        if (this.dropdown.classList.contains('show') && this.searchInput) {
            this.searchInput.focus();
        }
    }
    
    closeDropdown() {
        this.dropdown.classList.remove('show');
        this.trigger.classList.remove('active');
    }
    
    setData(wilayahList) {
        console.log('Setting data:', wilayahList);
        this.allOptions = wilayahList || [];
        this.filteredOptions = [...this.allOptions];
        this.renderOptions();
        
        if (this.allOptions.length > 0) {
            this.placeholder.textContent = 'Cari kabupaten/kota...';
            this.placeholder.style.color = '#94a3b8';
            this.trigger.style.background = '#ffffff';
        } else {
            this.placeholder.textContent = 'Tidak ada wilayah untuk SBU ini';
            this.placeholder.style.color = '#ef4444';
        }
    }
    
    renderOptions() {
        if (this.filteredOptions.length === 0) {
            this.optionsContainer.innerHTML = `
                <div class="searchable-select-empty">
                    <p>Tidak ada kabupaten/kota ditemukan</p>
                </div>
            `;
            return;
        }
        
       let html = '';
this.filteredOptions.forEach(wilayah => {
    html += `
        <div class="searchable-select-option" data-id="${wilayah.id}" data-name="${wilayah.nama}">
            <div class="searchable-select-option-name">${this.escapeHtml(wilayah.nama)}${wilayah.provinsi_nama ? ', ' + this.escapeHtml(wilayah.provinsi_nama) : ''}</div>
            <div class="searchable-select-option-code">Kode: ${wilayah.id}</div>
        </div>
    `;
});
        this.optionsContainer.innerHTML = html;
        
        // Add click event to options
        this.optionsContainer.querySelectorAll('.searchable-select-option').forEach(option => {
            option.addEventListener('click', () => {
                const id = option.dataset.id;
                const name = option.dataset.name;
                this.selectOption(id, name);
            });
        });
    }
    
 selectOption(id, name) {
    // name sudah berisi "Kabupaten/Kota, Provinsi" dari renderOptions
    this.selectedValue = { id, name };
    this.placeholder.textContent = name;
    this.placeholder.style.color = '#1e293b';
    this.closeDropdown();
    
    document.getElementById('selectedWilayahId').value = id;
    document.getElementById('selectedWilayahName').value = name; // Simpan nama lengkap (dengan provinsi)
    
    // Pisahkan kab/kota dan provinsi jika perlu
    const parts = name.split(', ');
    const kabKota = parts[0];
    const provinsi = parts[1] || '';
    document.getElementById('selectedWilayahKabKota').value = kabKota;
    document.getElementById('selectedWilayahProvinsi').value = provinsi;
    
    // Disable confirm button dulu
    const confirmBtn = document.getElementById('confirmWilayahBtn');
    confirmBtn.disabled = true;
    
    // PANGGIL CEK PARTNER
    checkPartnerByWilayah(id);
    
    if (this.options.onSelect) {
        this.options.onSelect(id, name);
    }
}
    
    filterOptions() {
    if (!this.searchInput) return;
    const searchTerm = this.searchInput.value.toLowerCase();
    this.filteredOptions = this.allOptions.filter(wilayah => 
        wilayah.nama.toLowerCase().includes(searchTerm) ||
        (wilayah.provinsi_nama && wilayah.provinsi_nama.toLowerCase().includes(searchTerm)) ||
        wilayah.id.toLowerCase().includes(searchTerm)
    );
    this.renderOptions();
}
    
    showLoading() {
        this.placeholder.textContent = 'Memuat data wilayah...';
        this.optionsContainer.innerHTML = `
            <div class="searchable-select-empty">
                <div class="spinner-small" style="margin: 0 auto 10px;"></div>
                <p>Memuat data wilayah...</p>
            </div>
        `;
    }
    
    showError(message) {
        this.placeholder.textContent = 'Gagal memuat data';
        this.optionsContainer.innerHTML = `
            <div class="searchable-select-empty">
                <p style="color: #ef4444;">⚠️ ${message}</p>
                <button type="button" onclick="retryLoadWilayah()" style="margin-top: 8px; padding: 4px 12px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer;">Coba Lagi</button>
            </div>
        `;
    }
    
    escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Global variables
let wilayahSelectInstance = null;

async function loadWilayahBySbu() {
    const sbuId = document.getElementById('selectedSbuId').value;
    const confirmBtn = document.getElementById('confirmWilayahBtn');
    
    console.log('Loading wilayah for SBU ID:', sbuId);
    
    if (!sbuId) {
        console.error('SBU ID not found');
        if (wilayahSelectInstance) {
            wilayahSelectInstance.showError('SBU tidak ditemukan');
        }
        if (confirmBtn) confirmBtn.disabled = true;
        return;
    }
    
    if (wilayahSelectInstance) {
        wilayahSelectInstance.showLoading();
    }
    if (confirmBtn) confirmBtn.disabled = true;
    
    try {
        const response = await fetch(`/api/wilayah/by-sbu/${sbuId}`);
        const result = await response.json();
        
        console.log('API Response:', result);
        
        if (result.success && result.data) {
            if (result.data.length === 0) {
                wilayahSelectInstance.showError('Tidak ada wilayah yang terdaftar untuk SBU ini');
            } else {
                wilayahSelectInstance.setData(result.data);
            }
        } else {
            throw new Error(result.message || 'Gagal memuat data');
        }
    } catch (error) {
        console.error('Error:', error);
        if (wilayahSelectInstance) {
            wilayahSelectInstance.showError(error.message);
        }
    }
}

function retryLoadWilayah() {
    loadWilayahBySbu();
}

function closeWilayahModalAndCancel() {
    window.location.href = '{{ route("pipeline.index") }}';
}

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing wilayah modal...');
    
    // Cek apakah ada wilayah yang sudah dipilih (mode edit)
    const existingWilayahId = document.querySelector('input[name="kode_wilayah_id"]')?.value;
    const sbuId = document.getElementById('selectedSbuId')?.value;
    
    console.log('Existing wilayah:', existingWilayahId);
    console.log('SBU ID:', sbuId);
    
    if (existingWilayahId && existingWilayahId !== '') {
        // Sudah ada wilayah, langsung tampilkan form
        const modal = document.getElementById('initialWilayahModal');
        const formContainer = document.getElementById('pipelineFormContainer');
        
        if (modal) modal.style.display = 'none';
        if (formContainer) formContainer.style.display = 'block';
        return;
    }
    
    // Inisialisasi searchable select
    const container = document.getElementById('wilayahSearchableSelect');
    if (container) {
        wilayahSelectInstance = new SimpleSearchableSelect(container, {
            onSelect: (id, name) => {
                console.log('Wilayah selected:', id, name);
            }
        });
        
        // Load wilayah data
        if (sbuId && sbuId !== '') {
            loadWilayahBySbu();
        } else {
            wilayahSelectInstance.showError('SBU tidak ditemukan. Silakan login kembali.');
        }
    } else {
        console.error('Container wilayahSearchableSelect not found!');
    }
    
    // Pastikan form tersembunyi
    const formContainer = document.getElementById('pipelineFormContainer');
    if (formContainer) {
        formContainer.style.display = 'none';
    }
    
    // Disable semua input di form
    const formElements = document.querySelectorAll('#pipelineFormContainer input, #pipelineFormContainer select, #pipelineFormContainer textarea, #pipelineFormContainer button');
    formElements.forEach(element => {
        element.disabled = true;
    });
    
    // Tampilkan modal
    const modal = document.getElementById('initialWilayahModal');
    if (modal) {
        modal.style.display = 'flex';
        console.log('Modal displayed');
    }
});
let generatedPartnerData = null;

// Fungsi untuk cek partner berdasarkan wilayah
async function checkPartnerByWilayah(kabupatenId) {
    const partnerSection = document.getElementById('partnerCheckSection');
    const partnerSelectSection = document.getElementById('partnerSelectSection');
    const existInfo = document.getElementById('partnerExistInfo');
    const notExistInfo = document.getElementById('partnerNotExistInfo');
    const loadingInfo = document.getElementById('partnerLoadingInfo');
    const confirmBtn = document.getElementById('confirmWilayahBtn');
    const partnerSelect = document.getElementById('partnerSelect');
    
    // Reset partner select
    partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
    partnerSelectSection.style.display = 'none';
    
    // Tampilkan section loading
    partnerSection.style.display = 'block';
    loadingInfo.style.display = 'block';
    existInfo.style.display = 'none';
    notExistInfo.style.display = 'none';
    confirmBtn.disabled = true;
    
    try {
        const response = await fetch(`/api/check-partner-by-wilayah/${kabupatenId}`);
        const result = await response.json();
        
        loadingInfo.style.display = 'none';
        
        if (result.exists && result.partners && result.partners.length > 0) {
            // Ada partner, tampilkan dropdown partner
            existInfo.style.display = 'block';
            notExistInfo.style.display = 'none';
            partnerSelectSection.style.display = 'block';
            
            // Isi dropdown partner
            result.partners.forEach(partner => {
                const option = document.createElement('option');
                option.value = partner.id;
                option.textContent = `${partner.kode_partner} - ${partner.nama_perusahaan}`;
                option.setAttribute('data-partner-name', partner.nama_perusahaan);
                option.setAttribute('data-partner-code', partner.kode_partner);
                partnerSelect.appendChild(option);
            });
            
            // Simpan daftar partner
            window.partnersList = result.partners;
            
            // Jangan enable confirm dulu, tunggu user pilih partner
            confirmBtn.disabled = true;
            
            // Event listener untuk pilihan partner
           // Saat partner dipilih
partnerSelect.onchange = function() {
    if (this.value) {
        const selectedPartner = result.partners.find(p => p.id == this.value);
        if (selectedPartner) {
            window.selectedPartnerId = selectedPartner.id;
            window.selectedPartnerData = selectedPartner;
            document.getElementById('selectedPartnerId').value = selectedPartner.id;
            document.getElementById('selectedPartnerName').value = selectedPartner.nama_perusahaan;
            confirmBtn.disabled = false;
        }
    }
};
            
        } else {
            // Belum ada partner
            existInfo.style.display = 'none';
            notExistInfo.style.display = 'block';
            partnerSelectSection.style.display = 'none';
            confirmBtn.disabled = true;
            window.selectedPartnerId = null;
        }
    } catch (error) {
        console.error('Error checking partner:', error);
        loadingInfo.style.display = 'none';
        notExistInfo.style.display = 'block';
        partnerSelectSection.style.display = 'none';
        notExistInfo.innerHTML = `
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            ⚠️ Gagal mengecek partner: ${error.message}
        `;
    }
}

async function generateTemporaryPartner() {
    const wilayahId = document.getElementById('selectedWilayahId').value;
    const wilayahName = document.getElementById('selectedWilayahName').value;
    const sbuId = document.getElementById('selectedSbuId').value;
    const sbuName = document.getElementById('modal_sbu_info').value;
    
    if (!wilayahId) {
        alert('Pilih wilayah terlebih dahulu!');
        return;
    }
    
    const generateBtn = document.getElementById('generatePartnerBtn');
    const originalText = generateBtn.innerHTML;
    generateBtn.innerHTML = '<div class="spinner-small" style="display: inline-block; margin-right: 8px;"></div> Generating...';
    generateBtn.disabled = true;
    
    try {
        const response = await fetch('/api/generate-temporary-partner', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                wilayah_id: wilayahId,
                wilayah_name: wilayahName,
                sbu_id: sbuId,
                sbu_name: sbuName
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Sembunyikan not exist info
            document.getElementById('partnerNotExistInfo').style.display = 'none';
            document.getElementById('partnerExistInfo').style.display = 'block';
            
            // Tampilkan dropdown partner section
            const partnerSelectSection = document.getElementById('partnerSelectSection');
            const partnerSelect = document.getElementById('partnerSelect');
            partnerSelectSection.style.display = 'block';
            partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
            
            // Tambahkan partner yang baru digenerate ke dropdown
            const newPartner = result.partner;
            const option = document.createElement('option');
            option.value = newPartner.id;
            option.textContent = `${newPartner.kode_partner} - ${newPartner.nama_perusahaan} (NEW)`;
            option.setAttribute('data-partner-name', newPartner.nama_perusahaan);
            option.setAttribute('data-partner-code', newPartner.kode_partner);
            option.setAttribute('data-partner-pic', newPartner.pic);
            option.setAttribute('data-partner-email', newPartner.email);
            option.setAttribute('data-partner-phone', newPartner.no_hp);
            option.setAttribute('data-partner-address', newPartner.alamat);
            option.setAttribute('data-is-new', 'true');
            partnerSelect.appendChild(option);
            
            // Pilih otomatis partner yang baru dibuat
            partnerSelect.value = newPartner.id;
            window.selectedPartnerId = newPartner.id;
            window.selectedPartnerData = {
                id: newPartner.id,
                kode_partner: newPartner.kode_partner,
                nama_perusahaan: newPartner.nama_perusahaan,
                pic: newPartner.pic,
                email: newPartner.email,
                no_hp: newPartner.no_hp,
                alamat: newPartner.alamat
            };
            
            // Enable confirm button
            document.getElementById('confirmWilayahBtn').disabled = false;
            
            // Tampilkan notifikasi sukses
            showNotification('Partner temporary berhasil dibuat!', 'success');
        } else {
            throw new Error(result.message || 'Gagal membuat partner');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message, 'error');
    } finally {
        generateBtn.innerHTML = originalText;
        generateBtn.disabled = false;
    }
}
async function confirmWilayah() {
    const wilayahId = document.getElementById('selectedWilayahId').value;
    const wilayahKabKota = document.getElementById('selectedWilayahKabKota').value;
    const wilayahProvinsi = document.getElementById('selectedWilayahProvinsi').value;
    const partnerId = window.selectedPartnerId;
    const partnerName = window.selectedPartnerData?.nama_perusahaan || '';
    
    if (!wilayahId) {
        alert('Silakan pilih wilayah kabupaten/kota terlebih dahulu!');
        return;
    }
    
    if (!partnerId) {
        alert('Silakan pilih partner terlebih dahulu!');
        return;
    }
    
    // Tampilkan loading
    const confirmBtn = document.getElementById('confirmWilayahBtn');
    const originalText = confirmBtn.innerHTML;
    confirmBtn.innerHTML = '<div class="spinner-small" style="display: inline-block;"></div> Memuat...';
    confirmBtn.disabled = true;
    
    try {
        // Generate pipeline code
        const response = await fetch(`/api/generate-pipeline-code/${wilayahId}`);
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message);
        }
        
        // Set pipeline code
        document.getElementById('pipeline_code').value = result.pipeline_code;
        
        // SET WILAYAH DISPLAY
        const wilayahDisplay = document.getElementById('wilayah_proyek_display');
        if (wilayahDisplay) {
            const displayText = wilayahProvinsi 
                ? `${wilayahId} - ${wilayahKabKota}, ${wilayahProvinsi}`
                : `${wilayahId} - ${wilayahKabKota}`;
            wilayahDisplay.value = displayText;
        }
        
        // Set hidden input wilayah
        const wilayahHidden = document.getElementById('kode_wilayah_id_hidden');
        if (wilayahHidden) {
            wilayahHidden.value = wilayahId;
        }
        
        // 🔥 SET PARTNER DI FORM - Perbaiki di sini
        const partnerSelectElement = document.querySelector('select[name="partner_id"]');
        if (partnerSelectElement) {
            let optionExists = false;
            for (let i = 0; i < partnerSelectElement.options.length; i++) {
                if (partnerSelectElement.options[i].value == partnerId) {
                    partnerSelectElement.options[i].selected = true;
                    optionExists = true;
                    break;
                }
            }
            if (!optionExists) {
                const opt = document.createElement('option');
                opt.value = partnerId;
                opt.textContent = `${window.selectedPartnerData?.kode_partner || ''} - ${partnerName}`;
                opt.selected = true;
                partnerSelectElement.appendChild(opt);
            }
            partnerSelectElement.dispatchEvent(new Event('change'));
        }
        
        const partnerHidden = document.getElementById('partner_id_hidden');
if (partnerHidden) {
    partnerHidden.value = partnerId;
}

        // 🔥 LOAD STAKEHOLDER setelah partner terpilih
        const selectedPartnerId = partnerId;
        if (selectedPartnerId) {
            // Panggil fungsi load stakeholder
            await loadStakeholdersByPartner(selectedPartnerId);
        }
        
        // Tutup modal, buka form
        document.getElementById('initialWilayahModal').style.display = 'none';
        document.getElementById('pipelineFormContainer').style.display = 'block';
        
        // Enable form inputs
        document.querySelectorAll('#pipelineFormContainer input, #pipelineFormContainer select, #pipelineFormContainer textarea, #pipelineFormContainer button').forEach(el => el.disabled = false);
        
        showNotification(`Pipeline code: ${result.pipeline_code} berhasil dibuat`, 'success');
        
    } catch (error) {
        console.error(error);
        showNotification(error.message, 'error');
        confirmBtn.innerHTML = originalText;
        confirmBtn.disabled = false;
    }
}
// Fungsi untuk load stakeholder berdasarkan partner
async function loadStakeholdersByPartner(partnerId) {
    const stakeholderSelect = document.getElementById('stakeholder_select');
    if (!stakeholderSelect) return;
    
    if (!partnerId) {
        stakeholderSelect.innerHTML = '<option value="">-- Pilih Partner Terlebih Dahulu --</option>';
        return;
    }
    
    stakeholderSelect.innerHTML = '<option value="">Loading...</option>';
    
    try {
        const response = await fetch(`/ajax/stakeholders-by-partner/${partnerId}`);
        const data = await response.json();
        
        stakeholderSelect.innerHTML = '<option value="">-- Pilih Stakeholder --</option>';
        
        if (data.length === 0) {
            stakeholderSelect.innerHTML = '<option value="">Tidak ada stakeholder</option>';
        } else {
            data.forEach(stakeholder => {
                stakeholderSelect.innerHTML += `
                    <option value="${stakeholder.id}" 
                            data-nama="${stakeholder.nama_perusahaan}"
                            data-pic="${stakeholder.pic || '-'}"
                            data-type="${stakeholder.type || '-'}"
                            data-partner="${stakeholder.partner}"
                            data-sbu="${stakeholder.sbu}"
                            data-wilayah="${stakeholder.wilayah}">
                        ${stakeholder.nama_perusahaan} (${stakeholder.type || '-'})
                    </option>
                `;
            });
        }
    } catch (err) {
        console.error('Error loading stakeholders:', err);
        stakeholderSelect.innerHTML = '<option value="">Gagal load stakeholder</option>';
    }
}
function onWilayahSelected(id, name) {
    // Ambil provinsi_id juga jika perlu
    const provinsiId = ''; // Sesuaikan dengan data dari API
    
    // Cek partner
    checkPartnerByWilayah(id, provinsiId);
}
</script>