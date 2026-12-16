@extends('admin.layouts.app')

@section('style')
    <style>
        .ps-card {
            background: #ffffff;
            border: 1px solid #e5e9f2;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .ps-header {
            padding: 24px 28px 20px;
        }

        .ps-title {
            color: #1f2937;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.3;
            margin: 0;
        }

        .ps-subtitle {
            color: #6b7280;
            font-size: 13.5px;
            margin: 4px 0 0;
        }

        .ps-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 20px;
        }

        .ps-tab-wrap {
            min-width: 460px;
        }

        .ps-tab-wrap .step-arrow-nav .nav-link {
            white-space: nowrap;
            padding: 10px 22px;
        }

        .ps-header-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .btn-ps-import {
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #4b3bc4;
            border-radius: 10px;
            height: 44px;
            padding: 0 18px;
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-ps-import:hover {
            background: #e0e7ff;
            color: #3730a3;
        }

        .btn-ps-export {
            background: #4b3bc4;
            border: 1px solid #4b3bc4;
            color: #ffffff;
            border-radius: 10px;
            height: 44px;
            padding: 0 18px;
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-ps-export:hover {
            background: #3f31a8;
            color: #ffffff;
        }

        .btn-ps-add {
            background: #3cc68a;
            border: 1px solid #3cc68a;
            color: #ffffff;
            border-radius: 10px;
            height: 44px;
            padding: 0 20px;
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-ps-add:hover {
            background: #33b079;
            border-color: #33b079;
            color: #ffffff;
        }

        .ps-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 0;
            align-items: center;
        }

        .ps-search-group {
            display: flex;
            align-items: stretch;
            width: 260px;
            max-width: 100%;
        }

        .ps-date-group {
            display: flex;
            align-items: stretch;
            width: 180px;
            max-width: 100%;
        }

        .ps-select {
            height: 44px;
            width: 170px;
            border: 1px solid #e5e9f2;
            border-radius: 9px;
            font-size: 13.5px;
            color: #4b5563;
            background-color: #ffffff;
            padding: 0 34px 0 14px;
        }

        /* Polished Flatpickr Date Picker Theme */
        .flatpickr-calendar {
            width: 312px !important;
            background: #ffffff !important;
            border: 1px solid #e5e9f2 !important;
            border-radius: 14px !important;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14) !important;
            padding: 12px !important;
            font-family: inherit !important;
            box-sizing: border-box !important;
            z-index: 1090 !important;
        }

        .flatpickr-calendar::before,
        .flatpickr-calendar::after {
            display: none !important;
        }

        .flatpickr-months {
            background: transparent !important;
            border-radius: 0 !important;
            padding: 0 2px 10px !important;
            margin-bottom: 8px !important;
            border-bottom: 1px solid #f1f5f9 !important;
            align-items: center !important;
            position: relative !important;
        }

        .flatpickr-months .flatpickr-month {
            background: transparent !important;
            color: #1f2937 !important;
            fill: #1f2937 !important;
            height: 34px !important;
            overflow: visible !important;
        }

        .flatpickr-months .flatpickr-prev-month,
        .flatpickr-months .flatpickr-next-month {
            position: absolute !important;
            top: 1px !important;
            width: 32px !important;
            height: 32px !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 8px !important;
            color: #4b5563 !important;
            fill: #4b5563 !important;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .flatpickr-months .flatpickr-prev-month {
            left: 2px !important;
        }

        .flatpickr-months .flatpickr-next-month {
            right: 2px !important;
        }

        .flatpickr-months .flatpickr-prev-month:hover,
        .flatpickr-months .flatpickr-next-month:hover {
            background: #eff6ff !important;
            color: #2563eb !important;
            fill: #2563eb !important;
        }

        .flatpickr-months .flatpickr-prev-month:hover svg,
        .flatpickr-months .flatpickr-next-month:hover svg {
            fill: #2563eb !important;
        }

        .flatpickr-months .flatpickr-prev-month svg,
        .flatpickr-months .flatpickr-next-month svg {
            width: 13px !important;
            height: 13px !important;
        }

        .flatpickr-current-month {
            font-size: 14px !important;
            font-weight: 600 !important;
            color: #1f2937 !important;
            padding: 0 !important;
            height: 34px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 4px;
            left: 12.5% !important;
            width: 75% !important;
        }

        .flatpickr-current-month .flatpickr-monthDropdown-months {
            background: transparent !important;
            color: #1f2937 !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            padding: 3px 6px !important;
            border-radius: 6px !important;
            margin: 0 !important;
        }

        .flatpickr-current-month .flatpickr-monthDropdown-months:hover {
            background: #f1f5f9 !important;
        }

        .flatpickr-current-month input.cur-year {
            color: #1f2937 !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            padding: 2px 4px !important;
        }

        .flatpickr-current-month .numInputWrapper {
            width: 5.5ch !important;
            border-radius: 6px !important;
        }

        .flatpickr-current-month .numInputWrapper:hover {
            background: #f1f5f9 !important;
        }

        .flatpickr-innerContainer,
        .flatpickr-rContainer,
        .flatpickr-days,
        .dayContainer {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
        }

        .flatpickr-weekdays {
            background: transparent !important;
            border-bottom: 0 !important;
            height: 28px !important;
            margin-bottom: 4px !important;
        }

        span.flatpickr-weekday {
            background: transparent !important;
            color: #6b7280 !important;
            font-weight: 600 !important;
            font-size: 11.5px !important;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .dayContainer {
            padding: 0 !important;
            gap: 2px 0;
        }

        .flatpickr-day {
            width: 14.2857143% !important;
            max-width: 38px !important;
            height: 36px !important;
            line-height: 34px !important;
            margin: 1px auto !important;
            border-radius: 9px !important;
            color: #374151 !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            border: 1px solid transparent !important;
            box-shadow: none !important;
            transition: background-color 0.12s ease, color 0.12s ease, border-color 0.12s ease;
        }

        .flatpickr-day:hover,
        .flatpickr-day:focus {
            background: #eff6ff !important;
            border-color: #bfdbfe !important;
            color: #2563eb !important;
        }

        .flatpickr-day.today {
            background: #f8fafc !important;
            border: 1.5px solid #2563eb !important;
            color: #2563eb !important;
            font-weight: 600 !important;
            box-shadow: none !important;
        }

        .flatpickr-day.today:hover,
        .flatpickr-day.today:focus {
            background: #eff6ff !important;
            border-color: #2563eb !important;
            color: #1d4ed8 !important;
        }

        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange,
        .flatpickr-day.selected:hover,
        .flatpickr-day.startRange:hover,
        .flatpickr-day.endRange:hover,
        .flatpickr-day.selected.inRange,
        .flatpickr-day.startRange.inRange,
        .flatpickr-day.endRange.inRange {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-radius: 9px !important;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.28) !important;
        }

        .flatpickr-day.inRange,
        .flatpickr-day.today.inRange,
        .flatpickr-day.prevMonthDay.inRange,
        .flatpickr-day.nextMonthDay.inRange {
            background: #eff6ff !important;
            border-color: #eff6ff !important;
            color: #1d4ed8 !important;
            border-radius: 6px !important;
            box-shadow: none !important;
        }

        .flatpickr-day.prevMonthDay,
        .flatpickr-day.nextMonthDay {
            color: #cbd5e1 !important;
        }

        .flatpickr-day.prevMonthDay:hover,
        .flatpickr-day.nextMonthDay:hover {
            background: #f8fafc !important;
            border-color: #e2e8f0 !important;
            color: #64748b !important;
        }

        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover {
            color: #e2e8f0 !important;
            background: transparent !important;
            border-color: transparent !important;
        }

        .ps-modal-date-wrap {
            position: relative;
        }

        .ps-modal-date-wrap .ps-input {
            padding-right: 40px;
            background: #ffffff;
            cursor: pointer;
        }

        .ps-modal-date-icon {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 16px;
            pointer-events: none;
        }

        .ps-search-group .form-control,
        .ps-date-group .form-control {
            height: 44px;
            border: 1px solid #e5e9f2;
            border-right: 0;
            border-radius: 9px 0 0 9px;
            font-size: 13.5px;
            color: #1f2937;
            background-color: #ffffff;
            padding-left: 14px;
        }

        .ps-search-group .form-control:focus,
        .ps-date-group .form-control:focus {
            border-color: #2d8cf0;
            box-shadow: none;
        }

        .ps-search-btn,
        .ps-date-btn {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            background: #f8fafc;
            border: 1px solid #2d8cf0;
            color: #2d8cf0;
            border-radius: 9px;
            margin-left: -1px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .ps-search-btn:hover,
        .ps-date-btn:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .ps-select {
            height: 44px;
            width: 185px;
            border: 1px solid #e5e9f2;
            border-radius: 9px;
            font-size: 13.5px;
            color: #4b5563;
            background-color: #ffffff;
            padding: 0 34px 0 14px;
        }

        .ps-select:focus {
            border-color: #2d8cf0;
            box-shadow: none;
        }

        .ps-table-wrap {
            padding: 0 28px;
        }

        .ps-table-box {
            border: 1px solid #e5e9f2;
            border-radius: 10px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .ps-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }

        .ps-table thead th {
            background-color: #f1f4f9;
            color: #1f2937;
            font-size: 13.5px;
            font-weight: 600;
            padding: 16px 18px;
            border-bottom: 1px solid #e5e9f2;
            white-space: nowrap;
        }

        .ps-table tbody tr {
            background-color: #ffffff;
            border-bottom: 1px solid #eef1f6;
        }

        .ps-table tbody tr:nth-child(even) {
            background-color: #fafbfd;
        }

        .ps-table tbody tr:last-child {
            border-bottom: 0;
        }

        .ps-table tbody td {
            padding: 16px 18px;
            vertical-align: middle;
            font-size: 13.5px;
            color: #374151;
        }

        .ps-student-name {
            font-weight: 700;
            color: #1f2937;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.01em;
        }

        .ps-student-link {
            background: transparent;
            border: 0;
            padding: 0;
            text-align: left;
            cursor: pointer;
            transition: color 0.15s ease;
        }

        .ps-student-link:hover {
            color: #2563eb;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .btn-ps-danger-soft {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 9px;
            height: 36px;
            padding: 0 14px;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-ps-danger-soft:hover {
            background: #fee2e2;
            color: #b91c1c;
        }

        .ps-poin-wrap {
            position: relative;
        }

        .ps-poin-wrap .ps-input {
            padding-right: 52px;
        }

        .ps-poin-suffix {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: #6b7280;
            pointer-events: none;
        }

        .ps-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            display: inline-block;
        }

        .ps-dot-ringan { background: #2563eb; }
        .ps-dot-sedang { background: #f59e0b; }
        .ps-dot-berat  { background: #ef4444; }

        .ps-detail-section {
            border: 1px solid #e5e9f2;
            border-radius: 12px;
            margin-bottom: 14px;
            overflow: hidden;
        }

        .ps-detail-section:last-child {
            margin-bottom: 0;
        }

        .ps-detail-section-head {
            padding: 12px 16px;
            background: #fafbfd;
            border-bottom: 1px solid #eef1f6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .ps-input-readonly {
            background: #f8fafc !important;
            border-color: #e5e9f2 !important;
            color: #475569 !important;
            cursor: default;
        }

        .ps-input-readonly:focus {
            border-color: #e5e9f2 !important;
            box-shadow: none !important;
        }

        .ps-file-picker {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .ps-file-picker:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .ps-file-picker-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .ps-file-picker-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #e5e9f2;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .ps-file-picker-name {
            font-size: 13.5px;
            font-weight: 600;
            color: #1f2937;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ps-file-picker-hint {
            font-size: 12px;
            color: #6b7280;
            margin-top: 1px;
        }

        .ps-file-picker-btn {
            height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            color: #374151;
            font-size: 12.5px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            flex-shrink: 0;
        }

        .ps-file-picker:hover .ps-file-picker-btn {
            border-color: #93c5fd;
            color: #2563eb;
        }

        .ps-file-clear-btn {
            height: 32px;
            width: 32px;
            border-radius: 8px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .ps-file-clear-btn:hover {
            background: #fee2e2;
            color: #b91c1c;
        }

        .ps-detail-section-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .ps-detail-section-body {
            padding: 14px 16px;
        }

        .ps-meta-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 3px;
        }

        .ps-meta-value {
            font-size: 13.5px;
            font-weight: 600;
            color: #1f2937;
            overflow-wrap: break-word;
        }

        .ps-bukti-card {
            border: 1px solid #e5e9f2;
            border-radius: 10px;
            overflow: hidden;
        }

        .ps-bukti-preview {
            background: #1a2234;
            min-height: 160px;
            max-height: 260px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
            overflow: hidden;
        }

        .ps-bukti-preview img {
            width: 100%;
            max-height: 260px;
            object-fit: contain;
            display: block;
        }

        .ps-bukti-meta {
            padding: 12px 14px;
            background: #ffffff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .ps-note-box {
            background: #f8fafc;
            border: 1px solid #e5e9f2;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
            color: #374151;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .ps-bobot-sub {
            font-size: 12px;
            color: #6b7280;
            margin-top: 2px;
        }

        .ps-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 92px;
            height: 30px;
            padding: 0 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 500;
            white-space: nowrap;
        }

        .ps-badge-ringan {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
        }

        .ps-badge-sedang {
            background: #fff6db;
            border: 1px solid #fde68a;
            color: #b45309;
        }

        .ps-badge-berat {
            background: #fdecec;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .ps-badge-selesai {
            background: #e6f7ee;
            border: 1px solid #a7f3d0;
            color: #059669;
            min-width: 148px;
        }

        .ps-badge-tanggungan {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #c2410c;
            min-width: 148px;
        }

        .ps-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: opacity 0.15s ease;
        }

        .ps-action-btn:hover {
            opacity: 0.85;
        }

        .ps-btn-edit {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
        }

        .ps-btn-delete {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .ps-footer {
            padding: 20px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .ps-footer-info {
            color: #6b7280;
            font-size: 13px;
        }

        .ps-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .ps-pagination .page-link {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #e5e9f2;
            background: #ffffff;
            color: #4b5563;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .ps-pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }

        .ps-pagination .page-item.disabled .page-link {
            color: #9ca3af;
            background: #f9fafb;
            pointer-events: none;
        }

        /* Modals */
        .ps-modal .modal-dialog {
            max-width: 640px;
        }

        #modal-detail {
            --bs-modal-width: 1160px;
        }

        .ps-modal.ps-detail-modal .modal-dialog {
            max-width: min(1160px, 94vw) !important;
            width: 94vw !important;
        }

        .ps-modal .modal-content {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
            max-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
        }

        .ps-modal .modal-content > form {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        .ps-modal .modal-header,
        .ps-modal .modal-footer {
            flex-shrink: 0;
        }

        .ps-modal .modal-body {
            padding: 22px 26px;
            overflow-y: auto;
            flex: 1 1 auto;
            min-height: 0;
        }

        .ps-modal .modal-header {
            padding: 22px 26px;
            border-bottom: 1px solid #e5e9f2;
            align-items: flex-start;
        }

        .ps-modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .ps-modal-subtitle {
            font-size: 13px;
            color: #6b7280;
            margin: 4px 0 0;
        }

        .ps-modal-close {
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
        }

        .ps-modal-close:hover {
            background: #e5e7eb;
            color: #1f2937;
        }

        .ps-modal .modal-body {
            padding: 22px 26px;
        }

        .ps-label {
            font-size: 13.5px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 7px;
            display: block;
        }

        .ps-input,
        .ps-textarea {
            border: 1px solid #d1d5db;
            border-radius: 9px;
            font-size: 14px;
            color: #1f2937;
            padding: 10px 14px;
        }

        .ps-input {
            height: 44px;
        }

        .ps-input:focus,
        .ps-textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .ps-modal .modal-footer {
            background: #f9fafb;
            border-top: 1px solid #e5e9f2;
            padding: 16px 26px;
            gap: 10px;
        }

        .btn-ps-cancel {
            height: 42px;
            padding: 0 20px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            color: #374151;
            font-size: 14px;
            font-weight: 500;
        }

        .btn-ps-cancel:hover {
            background: #f3f4f6;
            color: #1f2937;
        }

        .btn-ps-save {
            height: 42px;
            padding: 0 22px;
            border-radius: 9px;
            background: #2563eb;
            border: 1px solid #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
        }

        .btn-ps-save:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .ps-template-box {
            background: #eef4ff;
            border: 1px solid #c7d2fe;
            border-radius: 10px;
            padding: 14px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .ps-dropzone {
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            padding: 28px 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .ps-dropzone:hover,
        .ps-dropzone.is-dragover {
            border-color: #4b3bc4;
            background: #f5f3ff;
        }

        /* Import 3-step Stepper & States */
        .ps-import-stepper {
            padding: 14px 26px;
            border-bottom: 1px solid #e5e9f2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #ffffff;
        }

        .ps-step-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #6b7280;
            white-space: nowrap;
        }

        .ps-step-dot {
            width: 24px;
            height: 24px;
            border-radius: 999px;
            background: #e5e7eb;
            color: #6b7280;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ps-step-item.is-active {
            color: #1f2937;
            font-weight: 600;
        }

        .ps-step-item.is-active .ps-step-dot {
            background: #4b3bc4;
            color: #ffffff;
        }

        .ps-step-item.is-done {
            color: #1f2937;
            font-weight: 600;
        }

        .ps-step-item.is-done .ps-step-dot {
            background: #059669;
            color: #ffffff;
        }

        .ps-step-line {
            flex: 1;
            height: 2px;
            background: #e5e7eb;
            min-width: 24px;
        }

        .ps-step-line.is-done {
            background: #059669;
        }

        .ps-file-card {
            border: 1px solid #86efac;
            background: #ecfdf5;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .ps-file-card.is-invalid {
            border-color: #fecaca;
            background: #fef2f2;
        }

        .ps-file-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #059669;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .ps-file-card.is-invalid .ps-file-icon {
            background: #fee2e2;
            border-color: #fecaca;
            color: #dc2626;
        }

        .ps-import-warn {
            border: 1px solid #fecaca;
            background: #fef2f2;
            border-radius: 10px;
            padding: 14px 16px;
            color: #b91c1c;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
        }

        .ps-import-success-box {
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            border-radius: 12px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .ps-import-stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .ps-import-stat {
            border-radius: 12px;
            padding: 14px 12px;
            text-align: center;
        }

        .ps-import-skipped {
            border: 1px solid #fde68a;
            border-radius: 12px;
            overflow: hidden;
        }

        .ps-import-skipped-head {
            background: #fffbeb;
            padding: 10px 14px;
            border-bottom: 1px solid #fde68a;
            color: #92400e;
            font-weight: 600;
            font-size: 13px;
        }

        .ps-import-skipped-row {
            padding: 10px 14px;
            border-bottom: 1px solid #fef3c7;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12.5px;
            background: #ffffff;
        }

        .ps-import-skipped-row:last-child {
            border-bottom: 0;
        }

        .btn-ps-purple {
            height: 42px;
            padding: 0 22px;
            border-radius: 9px;
            background: #4b3bc4;
            border: 1px solid #4b3bc4;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
        }

        .btn-ps-purple:hover:not(:disabled) {
            background: #3f31a8;
            color: #ffffff;
        }

        .btn-ps-purple:disabled {
            background: #cbd5e1;
            border-color: #cbd5e1;
            color: #ffffff;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .ps-header {
                padding: 18px 16px 16px;
            }

            .ps-title {
                font-size: 20px;
            }

            .ps-header-actions {
                width: 100%;
            }

            .ps-header-actions .btn-ps-import,
            .ps-header-actions .btn-ps-export {
                flex: 1 1 calc(50% - 5px);
            }

            .ps-header-actions .btn-ps-add {
                width: 100%;
            }

            .ps-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .ps-tab-wrap {
                min-width: 0;
                width: 100%;
            }

            .ps-filter-bar {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .ps-search-group,
            .ps-date-group,
            .ps-select {
                width: 100%;
                min-width: 0;
            }

            .ps-table-wrap {
                padding: 0 16px;
            }

            .ps-footer {
                padding: 16px;
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {
            .ps-table {
                min-width: 760px;
            }

            .ps-modal .modal-header,
            .ps-modal .modal-body,
            .ps-modal .modal-footer {
                padding: 16px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="ps-card">
        <div class="ps-header">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="ps-title">Pelanggaran Siswa</h1>
                    <p class="ps-subtitle">Kelola catatan pelanggaran siswa serta data master jenis &amp; bobot poin pelanggaran</p>
                </div>

                <div class="ps-header-actions">
                    <button type="button" class="btn-ps-import" data-bs-toggle="modal" data-bs-target="#modal-import">
                        <i class="ri-upload-2-line"></i>
                        <span>Import</span>
                    </button>
                    <a href="{{ route('administrator.pelanggaran-siswa.export', request()->only(['date_from', 'date_to', 'kategori', 'status'])) }}"
                        class="btn-ps-export">
                        <i class="ri-download-2-line"></i>
                        <span>Export</span>
                    </a>
                    <button type="button" class="btn-ps-add" id="btn-open-create">
                        <i class="ri-add-line fs-18"></i>
                        <span>Tambah Pelanggaran</span>
                    </button>
                </div>
            </div>

            @php
                $dateDisplay = '';
                if (request()->filled('date_from') && request()->filled('date_to') && request('date_from') !== request('date_to')) {
                    $dateDisplay = \Carbon\Carbon::parse(request('date_from'))->locale('id')->translatedFormat('d M Y')
                        . ' – ' . \Carbon\Carbon::parse(request('date_to'))->locale('id')->translatedFormat('d M Y');
                } elseif (request()->filled('date_from')) {
                    $dateDisplay = \Carbon\Carbon::parse(request('date_from'))->locale('id')->translatedFormat('d M Y');
                }
            @endphp

            <div class="ps-toolbar">
                <div class="ps-tab-wrap">
                    <div class="step-arrow-nav">
                        <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="{{ route('administrator.pelanggaran-siswa.index') }}"
                                    class="nav-link active" role="tab" aria-selected="true">
                                    Pelanggaran Siswa
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ route('administrator.kategori-pelanggaran.index') }}"
                                    class="nav-link" role="tab" aria-selected="false">
                                    Master Data Pelanggaran
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <form action="{{ route('administrator.pelanggaran-siswa.index') }}" method="GET" class="ps-filter-bar" id="ps-filter-form">
                    <div class="ps-search-group">
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama siswa...">
                        <button type="submit" class="ps-search-btn" aria-label="Cari">
                            <i class="ri-search-line"></i>
                        </button>
                    </div>

                    <div class="ps-date-group">
                        <input type="text" id="ps-date-picker" class="form-control" value="{{ $dateDisplay }}"
                            placeholder="Pilih tanggal" autocomplete="off" readonly>
                        <input type="hidden" name="date_from" id="ps-date-from" value="{{ request('date_from') }}">
                        <input type="hidden" name="date_to" id="ps-date-to" value="{{ request('date_to') }}">
                        <button type="button" class="ps-date-btn" id="ps-date-trigger" aria-label="Pilih tanggal">
                            <i class="ri-calendar-line"></i>
                        </button>
                    </div>

                    <select name="kategori" class="form-select ps-select" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach (['Ringan', 'Sedang', 'Berat'] as $opt)
                            <option value="{{ $opt }}" {{ request('kategori') === $opt ? 'selected' : '' }}>
                                {{ $opt }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="form-select ps-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        @foreach (['Masih Tanggungan', 'Sudah Selesai'] as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>

                    @if (request()->filled('search') || request()->filled('date_from') || request()->filled('date_to') || request()->filled('kategori') || request()->filled('status'))
                        <a href="{{ route('administrator.pelanggaran-siswa.index') }}" class="btn btn-light border"
                            style="height: 44px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center;">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="ps-table-wrap">
            <div class="ps-table-box">
                <table class="ps-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;" class="text-center">No.</th>
                            <th>Nama</th>
                            <th>Pelanggaran</th>
                            <th style="width: 165px;" class="text-center">Tanggal Pelanggaran</th>
                            <th style="width: 130px;" class="text-center">Kategori</th>
                            <th style="width: 175px;" class="text-center">Status</th>
                            <th style="width: 115px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $item)
                            @php
                                $kategoriClass = match ($item->kategori) {
                                    'Ringan' => 'ps-badge-ringan',
                                    'Sedang' => 'ps-badge-sedang',
                                    default => 'ps-badge-berat',
                                };
                                $statusClass = $item->status === 'Sudah Selesai' ? 'ps-badge-selesai' : 'ps-badge-tanggungan';
                                $st = $item->student;
                                $stat = $studentStats[$item->student_id] ?? ['total' => 0, 'poin' => 0, 'by_jenis' => []];
                                $frekJenis = $stat['by_jenis'][$item->kategori_pelanggaran_id] ?? 1;
                                $timName = $st?->studentTeams?->first()?->hummataskTeam?->name ?? '-';
                                $buktiUrl = $item->bukti_file ? asset('storage/' . $item->bukti_file) : '';
                                $detailPayload = [
                                    'id'              => $item->id,
                                    'kode'            => $item->kode,
                                    'nama'            => ($st->name ?? '-') . ($st?->school ? ' (' . $st->school . ')' : ''),
                                    'tanggal_fmt'     => \Carbon\Carbon::parse($item->tanggal_pelanggaran)->locale('id')->translatedFormat('d F Y'),
                                    'tanggal_iso'     => \Carbon\Carbon::parse($item->tanggal_pelanggaran)->format('Y-m-d'),
                                    'divisi'          => $st?->division?->name ?? '-',
                                    'tim'             => $timName,
                                    'status_magang'   => $st?->internship_type ? 'Aktif — ' . ucfirst($st->internship_type) : '-',
                                    'jenis'           => $item->kategoriPelanggaran->nama_pelanggaran ?? '-',
                                    'kategori'        => $item->kategori,
                                    'bobot_poin'      => $item->kategoriPelanggaran->bobot_poin ?? 0,
                                    'dilaporkan_oleh' => $item->dilaporkan_oleh,
                                    'detail_durasi'   => $item->detail_durasi ?: '-',
                                    'bukti_url'       => $buktiUrl,
                                    'bukti_nama'      => $item->bukti_file ? basename($item->bukti_file) : '',
                                    'frekuensi_jenis' => 'Ke-' . $frekJenis . ' kali (' . ($item->kategoriPelanggaran->nama_pelanggaran ?? '-') . ')',
                                    'frekuensi_total' => $stat['total'] . ' pelanggaran (Total ' . $stat['poin'] . ' Poin)',
                                    'status'          => $item->status,
                                    'catatan'         => $item->catatan_kepala_magang ?: '-',
                                    'update_url'      => route('administrator.pelanggaran-siswa.update', $item->id),
                                    'delete_url'      => route('administrator.pelanggaran-siswa.destroy', $item->id),
                                    'student_id'      => $item->student_id,
                                    'kategori_id'     => $item->kategori_pelanggaran_id,
                                    'raw_detail'      => $item->detail_durasi ?? '',
                                    'raw_catatan'     => $item->catatan_kepala_magang ?? '',
                                    'sanksi'          => $item->kategoriPelanggaran->sanksi_tindakan ?? '-',
                                ];
                            @endphp
                            <tr class="ps-data-row">
                                <td class="text-center text-muted" data-label="No.">
                                    <span>{{ $data->firstItem() + $loop->index }}</span>
                                </td>
                                <td data-label="Nama">
                                    <button type="button" class="ps-student-name ps-student-link btn-detail"
                                        data-detail='@json($detailPayload)'>
                                        {{ $item->student->name ?? '-' }}
                                    </button>
                                </td>
                                <td data-label="Pelanggaran">
                                    <div>
                                        <div class="text-dark fw-medium">{{ $item->kategoriPelanggaran->nama_pelanggaran ?? '-' }}</div>
                                        <div class="ps-bobot-sub">Bobot: {{ $item->kategoriPelanggaran->bobot_poin ?? 0 }} Poin</div>
                                    </div>
                                </td>
                                <td class="text-center text-nowrap" data-label="Tanggal">
                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_pelanggaran)->locale('id')->translatedFormat('d M Y') }}</span>
                                </td>
                                <td class="text-center" data-label="Kategori">
                                    <span class="ps-badge {{ $kategoriClass }}">{{ $item->kategori }}</span>
                                </td>
                                <td class="text-center" data-label="Status">
                                    <span class="ps-badge {{ $statusClass }}">{{ $item->status }}</span>
                                </td>
                                <td class="text-center" data-label="Aksi">
                                    <div class="d-inline-flex gap-2">
                                        <button type="button" class="ps-action-btn ps-btn-edit btn-edit"
                                            title="Edit"
                                            data-detail='@json($detailPayload)'>
                                            <i class="ri-edit-box-line"></i>
                                        </button>
                                        <button type="button" class="ps-action-btn ps-btn-delete btn-delete"
                                            title="Hapus"
                                            data-url="{{ route('administrator.pelanggaran-siswa.destroy', $item->id) }}"
                                            data-name="{{ $item->student->name ?? '-' }}"
                                            data-jenis="{{ $item->kategoriPelanggaran->nama_pelanggaran ?? '-' }}"
                                            data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal_pelanggaran)->locale('id')->translatedFormat('d M Y') }}"
                                            data-poin="{{ $item->kategoriPelanggaran->bobot_poin ?? 0 }}"
                                            data-kategori="{{ $item->kategori }}">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            @php
                                $isFiltered = request()->filled('search')
                                    || request()->filled('date_from')
                                    || request()->filled('date_to')
                                    || request()->filled('kategori')
                                    || request()->filled('status');
                            @endphp
                            <tr>
                                <td colspan="7" class="text-center py-5 px-3">
                                    <div class="mb-2 text-muted">
                                        <i class="{{ $isFiltered ? 'ri-search-eye-line' : 'ri-shield-check-line' }}" style="font-size: 44px;"></i>
                                    </div>
                                    <h6 class="fw-semibold text-dark mb-1">
                                        {{ $isFiltered ? 'Data pelanggaran tidak ditemukan' : 'Belum ada data pelanggaran siswa' }}
                                    </h6>
                                    <p class="text-muted small mb-3">
                                        @if ($isFiltered)
                                            Tidak ditemukan catatan pelanggaran yang sesuai filter. Coba ubah kata kunci atau reset filter.
                                        @else
                                            Klik tombol "Tambah Pelanggaran" untuk mencatat pelanggaran siswa baru.
                                        @endif
                                    </p>
                                    @if ($isFiltered)
                                        <a href="{{ route('administrator.pelanggaran-siswa.index') }}" class="btn btn-light border">
                                            Reset Filter
                                        </a>
                                    @else
                                        <button type="button" class="btn-ps-add btn-open-create-empty">
                                            <i class="ri-add-line fs-18"></i>
                                            <span>Tambah Pelanggaran</span>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="ps-footer">
            <div class="ps-footer-info">
                @if ($data->total() > 0)
                    Menampilkan {{ $data->firstItem() }} sampai {{ $data->lastItem() }} dari {{ $data->total() }} data
                @else
                    Menampilkan 0 data
                @endif
            </div>

            @if ($data->hasPages())
                @php
                    $paginator = $data->withQueryString();
                @endphp
                <ul class="ps-pagination">
                    <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() ?? '#' }}" aria-label="Previous">&lsaquo;</a>
                    </li>
                    @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                        <li class="page-item {{ $page === $paginator->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                        </li>
                    @endfor
                    <li class="page-item {{ !$paginator->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() ?? '#' }}" aria-label="Next">&rsaquo;</a>
                    </li>
                </ul>
            @endif
        </div>
    </div>

    {{-- Modal Tambah Pelanggaran Siswa (Figma 30477:18729) --}}
    <div class="modal fade ps-modal" id="modal-pelanggaran" tabindex="-1" aria-labelledby="modalPelanggaranTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="ps-modal-title" id="modalPelanggaranTitle">Tambah Pelanggaran Siswa</h5>
                        <p class="ps-modal-subtitle">Catat data pelanggaran siswa beserta tanggal, kategori, dan statusnya.</p>
                    </div>
                    <button type="button" class="ps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="ri-close-line"></i>
                    </button>
                </div>

                <form id="form-pelanggaran" action="{{ route('administrator.pelanggaran-siswa.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_form_mode" id="ps-form-mode" value="create">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="student_id" class="ps-label">Nama Siswa <span class="text-danger">*</span></label>
                            <select class="form-select ps-input @error('student_id') is-invalid @enderror"
                                id="student_id" name="student_id" required>
                                <option value="">Pilih siswa...</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" {{ (string) old('student_id') === (string) $student->id ? 'selected' : '' }}>
                                        {{ strtoupper($student->name) }}{{ $student->school ? ' — ' . $student->school : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="dilaporkan_oleh" class="ps-label">Dilaporkan Oleh<span class="text-danger">*</span></label>
                            <input type="text"
                                class="form-control ps-input @error('dilaporkan_oleh') is-invalid @enderror"
                                id="dilaporkan_oleh" name="dilaporkan_oleh"
                                value="{{ old('dilaporkan_oleh', auth()->user()->name ?? 'Admin') }}"
                                placeholder="Nama pelapor / mentor" required>
                            @error('dilaporkan_oleh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori_pelanggaran_id" class="ps-label">Pelanggaran <span class="text-danger">*</span></label>
                            <select class="form-select ps-input @error('kategori_pelanggaran_id') is-invalid @enderror"
                                id="kategori_pelanggaran_id" name="kategori_pelanggaran_id" required>
                                <option value="" data-kategori="">Pilih jenis pelanggaran...</option>
                                @foreach ($kategoris as $kat)
                                    <option value="{{ $kat->id }}"
                                        data-kategori="{{ $kat->kategori }}"
                                        {{ (string) old('kategori_pelanggaran_id') === (string) $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_pelanggaran }} ({{ $kat->bobot_poin }} Poin)
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_pelanggaran_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="tanggal_pelanggaran" class="ps-label">Tanggal Pelanggaran <span class="text-danger">*</span></label>
                                <div class="ps-modal-date-wrap">
                                    <input type="text"
                                        class="form-control ps-input @error('tanggal_pelanggaran') is-invalid @enderror"
                                        id="tanggal_pelanggaran" name="tanggal_pelanggaran"
                                        value="{{ old('tanggal_pelanggaran', now()->format('Y-m-d')) }}"
                                        placeholder="Pilih tanggal" autocomplete="off" required>
                                    <i class="ri-calendar-line ps-modal-date-icon"></i>
                                </div>
                                @error('tanggal_pelanggaran')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                                <label for="status" class="ps-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select ps-input @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                    <option value="Masih Tanggungan" {{ old('status', 'Masih Tanggungan') === 'Masih Tanggungan' ? 'selected' : '' }}>Masih Tanggungan</option>
                                    <option value="Sudah Selesai" {{ old('status') === 'Sudah Selesai' ? 'selected' : '' }}>Sudah Selesai</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="detail_durasi" class="ps-label">Catatan / Keterangan (Opsional)</label>
                            <textarea class="form-control ps-textarea @error('detail_durasi') is-invalid @enderror"
                                id="detail_durasi" name="detail_durasi" rows="3"
                                placeholder="Terlambat 20 menit tanpa konfirmasi sebelumnya kepada pembimbing lapangan.">{{ old('detail_durasi') }}</textarea>
                            @error('detail_durasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-ps-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-ps-save" id="ps-submit-btn">Simpan Pelanggaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Import Data Pelanggaran (Figma 3-step: Upload, File Terpilih, Selesai & Detail — pure FE) --}}
    @php
        $hasImportResult = session()->has('import_total');
        $impTotal   = (int) session('import_total', 0);
        $impSuccess = (int) session('import_success', 0);
        $impSkipped = (int) session('import_fail', 0);
        $impErrors  = (array) session('import_errors', []);
    @endphp
    <div class="modal fade ps-modal" id="modal-import" tabindex="-1" aria-labelledby="modalImportTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 650px;">
            <div class="modal-content">
                <div class="modal-header align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-inline-flex align-items-center justify-content-center" id="imp-head-icon-wrap"
                            style="width: 42px; height: 42px; border-radius: 11px; background: #eef2ff; border: 1px solid #c7d2fe; color: #4b3bc4; flex-shrink: 0;">
                            <i class="ri-upload-2-line fs-18" id="imp-head-icon"></i>
                        </div>
                        <div>
                            <h5 class="ps-modal-title" id="modalImportTitle">Import Data Pelanggaran</h5>
                            <p class="ps-modal-subtitle mb-0" id="imp-head-subtitle">Unggah file Excel atau CSV untuk menambahkan data sekaligus.</p>
                        </div>
                    </div>
                    <button type="button" class="ps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="ri-close-line"></i>
                    </button>
                </div>

                {{-- 3-Step Stepper --}}
                <div class="ps-import-stepper">
                    <div class="ps-step-item is-active" id="imp-step-1">
                        <span class="ps-step-dot" id="imp-dot-1">1</span>
                        <span>Unggah File</span>
                    </div>
                    <div class="ps-step-line" id="imp-line-1"></div>
                    <div class="ps-step-item" id="imp-step-2">
                        <span class="ps-step-dot" id="imp-dot-2">2</span>
                        <span id="imp-label-2">Pratinjau &amp; Validasi</span>
                    </div>
                    <div class="ps-step-line" id="imp-line-2"></div>
                    <div class="ps-step-item" id="imp-step-3">
                        <span class="ps-step-dot" id="imp-dot-3">3</span>
                        <span>Selesai</span>
                    </div>
                </div>

                <form id="form-import-pelanggaran" action="{{ route('administrator.pelanggaran-siswa.import.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="file" id="import_file" name="file" accept=".xlsx,.csv" class="d-none">

                        {{-- STEP 1: UNGGAH FILE --}}
                        <div id="imp-panel-1">
                            <div class="ps-template-box mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="ri-file-list-3-line fs-20" style="color: #4b3bc4;"></i>
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size: 13.5px;">Gunakan Template Resmi</div>
                                        <div style="font-size: 12.5px; color: #4b3bc4;">Pastikan urutan kolom sesuai agar proses validasi lancar.</div>
                                    </div>
                                </div>
                                <a href="{{ route('administrator.pelanggaran-siswa.import.template') }}"
                                    class="btn btn-sm bg-white border fw-semibold px-3 py-2"
                                    style="border-radius: 8px; color: #4b3bc4; border-color: #c7d2fe !important;">
                                    <i class="ri-download-2-line me-1"></i> Unduh Template
                                </a>
                            </div>

                            <label for="import_file" class="ps-dropzone d-block w-100 mb-3" id="imp-dropzone">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                                    style="width: 48px; height: 48px; background: #eef2ff; color: #4b3bc4;">
                                    <i class="ri-upload-cloud-2-line fs-22"></i>
                                </div>
                                <div class="fw-medium text-dark mb-1" style="font-size: 14px;">
                                    Seret &amp; lepas file di sini, atau <span style="color: #4b3bc4; font-weight: 600;">Pilih File dari Komputer</span>
                                </div>
                                <div class="text-muted mb-3" style="font-size: 12.5px;">
                                    Format yang didukung: .xlsx, .csv &bull; Ukuran maksimal 5 MB
                                </div>
                                <span class="btn btn-sm bg-white border px-3 py-2 fw-medium text-dark" style="border-radius: 8px;">Jelajahi File</span>
                            </label>

                            @error('file')
                                <div class="alert alert-danger py-2 px-3 small mb-3">{{ $message }}</div>
                            @enderror

                            <p class="text-muted mb-0" style="font-size: 12.5px; line-height: 1.5;">
                                Catatan: Kolom wajib mencakup <strong>nama_siswa</strong>, <strong>jenis_pelanggaran</strong>,
                                <strong>tanggal_pelanggaran</strong> (YYYY-MM-DD), <strong>dilaporkan_oleh</strong>, dan <strong>status</strong>.
                            </p>
                        </div>

                        {{-- STEP 2: FILE TERPILIH / FILE SIAP --}}
                        <div id="imp-panel-2" class="d-none">
                            <div class="ps-file-card mb-3" id="imp-file-card">
                                <div class="d-flex align-items-center gap-3 overflow-hidden">
                                    <div class="ps-file-icon" id="imp-file-icon">
                                        <i class="ri-file-excel-2-line"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="fw-bold text-dark text-truncate" id="imp-file-name" style="font-size: 14px;">-</div>
                                        <div class="small fw-medium" id="imp-file-meta" style="color: #059669;">-</div>
                                    </div>
                                </div>
                                <button type="button" class="ps-action-btn ps-btn-delete flex-shrink-0" id="imp-btn-remove" title="Hapus file">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>

                            <div class="ps-import-warn">
                                <i class="ri-error-warning-line fs-18 flex-shrink-0 mt-1"></i>
                                <div>
                                    <div class="fw-semibold mb-1">Format File Wajib .xlsx / .csv</div>
                                    <div>Jika file yang dipilih bukan format Excel (.xlsx) atau CSV (.csv) atau melebihi 5 MB, sistem akan menolak proses import.</div>
                                </div>
                            </div>
                        </div>

                        {{-- STEP 3: SELESAI & DETAIL --}}
                        <div id="imp-panel-3" class="d-none">
                            <div class="ps-import-success-box mb-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                    style="width: 44px; height: 44px; background: #059669; color: #ffffff; font-size: 22px;">
                                    <i class="ri-check-line"></i>
                                </span>
                                <div>
                                    <div class="fw-bold" style="color: #065f46; font-size: 15px;">Data Pelanggaran Berhasil Masuk ke Sistem</div>
                                    <div style="color: #047857; font-size: 13px;">
                                        {{ $impSuccess }} data valid telah otomatis terintegrasi ke tabel Pelanggaran Siswa dan siap ditindaklanjuti.
                                    </div>
                                </div>
                            </div>

                            <div class="ps-import-stat-grid mb-3">
                                <div class="ps-import-stat" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="fs-22 fw-bold text-dark">{{ $impTotal }}</div>
                                    <div class="small text-muted">Total Baris File</div>
                                </div>
                                <div class="ps-import-stat" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                                    <div class="fs-22 fw-bold" style="color: #059669;">{{ $impSuccess }}</div>
                                    <div class="small" style="color: #047857;">Masuk ke Sistem</div>
                                </div>
                                <div class="ps-import-stat" style="background: #fffbeb; border: 1px solid #fde68a;">
                                    <div class="fs-22 fw-bold" style="color: #b45309;">{{ $impSkipped }}</div>
                                    <div class="small" style="color: #92400e;">Dilewati / Gagal</div>
                                </div>
                            </div>

                            @if ($impSkipped > 0)
                                <div class="ps-import-skipped">
                                    <div class="ps-import-skipped-head">
                                        <i class="ri-alert-line me-1"></i> Catatan Baris Dilewati ({{ $impSkipped }})
                                    </div>
                                    @foreach ($impErrors as $errLine)
                                        @php
                                            $barisLabel = 'Baris';
                                            $errDetail = $errLine;
                                            if (preg_match('/^Baris\s+(\d+):\s*(.*)$/i', $errLine, $m)) {
                                                $barisLabel = 'Baris #' . $m[1];
                                                $errDetail = $m[2];
                                            }
                                        @endphp
                                        <div class="ps-import-skipped-row">
                                            <span class="badge flex-shrink-0" style="background: #fef3c7; color: #92400e; padding: 5px 8px; border-radius: 6px;">
                                                {{ $barisLabel }}
                                            </span>
                                            <span class="text-dark">{{ $errDetail }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Step 1 --}}
                    <div class="modal-footer" id="imp-footer-1">
                        <button type="button" class="btn-ps-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn-ps-purple" id="imp-btn-next" disabled>Lanjutkan Import</button>
                    </div>

                    {{-- Footer Step 2 --}}
                    <div class="modal-footer justify-content-between d-none" id="imp-footer-2">
                        <button type="button" class="btn-ps-cancel" id="imp-btn-change">Ganti File</button>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn-ps-cancel" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-ps-purple" id="imp-btn-submit">Import Sekarang</button>
                        </div>
                    </div>

                    {{-- Footer Step 3 --}}
                    <div class="modal-footer justify-content-between d-none" id="imp-footer-3">
                        <button type="button" class="btn-ps-cancel" id="imp-btn-again">Import File Lain</button>
                        <button type="button" class="btn-ps-save" data-bs-dismiss="modal">Tutup &amp; Muat Ulang Tabel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Detail & Kelola Pelanggaran (1 Modal, 2 Mode: Show & Edit) --}}
    <div class="modal fade ps-modal ps-detail-modal" id="modal-detail" tabindex="-1" aria-labelledby="modalDetailTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: min(1160px, 94vw); width: 94vw;">
            <div class="modal-content">
                <div class="modal-header align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; border-radius: 12px; background: #eff6ff; color: #2563eb; flex-shrink: 0;">
                            <i class="ri-file-text-line fs-18" id="detail-header-icon"></i>
                        </span>
                        <div>
                            <h5 class="ps-modal-title" id="modalDetailTitle">Detail Pelanggaran</h5>
                            <p class="ps-modal-subtitle mb-0" id="modalDetailSubtitle">Role Admin &bull; Ringkasan data pelanggaran peserta magang.</p>
                        </div>
                    </div>

                    {{-- Header actions: Mode View --}}
                    <div class="d-flex align-items-center gap-2" id="detail-view-actions">
                        <button type="button" class="btn btn-sm d-inline-flex align-items-center gap-1" id="detail-btn-edit"
                            style="background: #eff6ff; border: 1px solid #bfdbfe; color: #2563eb; border-radius: 8px; height: 34px; padding: 0 12px; font-weight: 500;">
                            <i class="ri-edit-box-line"></i> Edit
                        </button>
                        <button type="button" class="ps-action-btn ps-btn-delete" id="detail-btn-delete" title="Hapus"
                            style="width: 34px; height: 34px;">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                        <button type="button" class="ps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>

                    {{-- Header actions: Mode Edit --}}
                    <div class="d-flex align-items-center gap-2 d-none" id="detail-edit-actions">
                        <button type="button" class="btn-ps-danger-soft" id="edit-detail-btn-delete">
                            <i class="ri-delete-bin-line"></i>
                            <span class="d-none d-sm-inline">Hapus Pelanggaran</span>
                        </button>
                        <button type="button" class="ps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>
                </div>

                {{-- MODE SHOW (Read-only) --}}
                <div class="modal-body" id="detail-view-body">
                    {{-- 1. Informasi Peserta & Magang --}}
                    <div class="ps-detail-section">
                        <div class="ps-detail-section-head">
                            <h6 class="ps-detail-section-title">Informasi Peserta &amp; Magang</h6>
                        </div>
                        <div class="ps-detail-section-body">
                            <div class="row g-3">
                                <div class="col-md-4 col-sm-6">
                                    <div class="ps-meta-label">Nama Peserta</div>
                                    <div class="ps-meta-value" id="det-nama">-</div>
                                </div>
                                <div class="col-md-2 col-sm-6">
                                    <div class="ps-meta-label">Tanggal</div>
                                    <div class="ps-meta-value" id="det-tanggal">-</div>
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <div class="ps-meta-label">Divisi</div>
                                    <div class="ps-meta-value" id="det-divisi">-</div>
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <div class="ps-meta-label">Tim</div>
                                    <div class="ps-meta-value" id="det-tim">-</div>
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <div class="ps-meta-label">Status Magang</div>
                                    <div><span class="ps-badge ps-badge-ringan" style="min-width: 0; font-size: 11.5px; height: 26px; padding: 0 10px;" id="det-status-magang">-</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Informasi Pelanggaran & Bukti --}}
                    <div class="ps-detail-section">
                        <div class="ps-detail-section-head">
                            <h6 class="ps-detail-section-title">Informasi Pelanggaran</h6>
                            <span class="ps-badge ps-badge-ringan" id="det-kat-poin">-</span>
                        </div>
                        <div class="ps-detail-section-body">
                            <div class="row g-3 mb-3">
                                <div class="col-md-7">
                                    <div class="ps-meta-label">Jenis Pelanggaran</div>
                                    <div class="ps-meta-value" id="det-jenis">-</div>
                                </div>
                                <div class="col-md-5">
                                    <div class="ps-meta-label">Dilaporkan oleh</div>
                                    <div class="ps-meta-value" id="det-pelapor">-</div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="ps-meta-label">Detail / Durasi</div>
                                <div class="ps-meta-value fw-normal" id="det-durasi">-</div>
                            </div>
                            <div>
                                <div class="ps-meta-label">Bukti</div>
                                <div id="det-bukti-empty" class="text-muted small py-2">Tidak ada lampiran bukti (-)</div>
                                <div id="det-bukti-wrap" class="ps-bukti-card d-none">
                                    <div class="ps-bukti-preview" id="det-bukti-preview"></div>
                                    <div class="ps-bukti-meta">
                                        <div class="fw-semibold text-dark small" id="det-bukti-nama">-</div>
                                        <a href="#" id="det-bukti-link" target="_blank" rel="noopener"
                                            class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                                            Buka Ukuran Penuh <i class="ri-external-link-line ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Riwayat Frekuensi & Rekomendasi Sistem --}}
                    <div class="ps-detail-section">
                        <div class="ps-detail-section-head">
                            <h6 class="ps-detail-section-title">Riwayat Frekuensi &amp; Rekomendasi Sistem</h6>
                        </div>
                        <div class="ps-detail-section-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="ps-meta-label">Frekuensi Jenis</div>
                                    <div class="ps-meta-value" id="det-frek-jenis">-</div>
                                </div>
                                <div class="col-md-4">
                                    <div class="ps-meta-label">Frekuensi Total</div>
                                    <div class="ps-meta-value" id="det-frek-total">-</div>
                                </div>
                                <div class="col-md-4">
                                    <div class="ps-meta-label">Rekomendasi Sistem</div>
                                    <div class="ps-meta-value">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Tindak Lanjut & Catatan Kepala Magang --}}
                    <div class="ps-detail-section">
                        <div class="ps-detail-section-head">
                            <h6 class="ps-detail-section-title">Tindak Lanjut &amp; Catatan Kepala Magang</h6>
                            <span class="ps-badge ps-badge-tanggungan" id="det-status-badge">-</span>
                        </div>
                        <div class="ps-detail-section-body">
                            <div class="mb-3">
                                <div class="ps-meta-label">Status Tindak Lanjut</div>
                                <div class="ps-meta-value" id="det-status-text">-</div>
                            </div>
                            <div>
                                <div class="ps-meta-label">Catatan Kepala Magang</div>
                                <div class="ps-note-box">
                                    <i class="ri-chat-1-line text-muted"></i>
                                    <span id="det-catatan">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between" id="detail-view-footer">
                    <small class="text-muted d-none d-sm-inline">
                        <i class="ri-information-line me-1"></i>Klik tombol Edit di kanan atas untuk mengubah pelanggaran, kategori, atau status.
                    </small>
                    <button type="button" class="btn-ps-save ms-auto" data-bs-dismiss="modal">Tutup</button>
                </div>

                {{-- MODE EDIT (Detail & Kelola Pelanggaran) --}}
                <form id="form-edit-detail" action="{{ old('_edit_url', '#') }}" method="POST" enctype="multipart/form-data" class="d-none">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form_mode" value="edit">
                    <input type="hidden" name="_edit_url" id="edit-form-url" value="{{ old('_edit_url') }}">
                    <input type="hidden" name="student_id" id="edit-student-id" value="{{ old('student_id') }}">

                    <div class="modal-body">
                        {{-- 1. Informasi Peserta & Magang --}}
                        <div class="ps-detail-section">
                            <div class="ps-detail-section-head">
                                <h6 class="ps-detail-section-title">Informasi Peserta &amp; Magang</h6>
                            </div>
                            <div class="ps-detail-section-body">
                                <div class="row g-3 align-items-start">
                                    <div class="col-md-4 col-sm-6">
                                        <div class="ps-meta-label">Nama Peserta</div>
                                        <div class="ps-meta-value" id="ed-nama">-</div>
                                    </div>
                                    <div class="col-md-2 col-sm-6">
                                        <div class="ps-meta-label">Tanggal</div>
                                        <div class="ps-meta-value" id="ed-tanggal">-</div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="ps-meta-label">Divisi</div>
                                        <div class="ps-meta-value" id="ed-divisi">-</div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="ps-meta-label">Tim</div>
                                        <div class="ps-meta-value" id="ed-tim">-</div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="ps-meta-label">Status Magang</div>
                                        <div>
                                            <span class="ps-badge ps-badge-ringan" style="min-width: 0; font-size: 11.5px; height: 26px; padding: 0 10px;" id="ed-status-magang">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Informasi & Pengaturan Pelanggaran --}}
                        <div class="ps-detail-section">
                            <div class="ps-detail-section-head">
                                <h6 class="ps-detail-section-title">Informasi &amp; Pengaturan Pelanggaran</h6>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge rounded-pill fw-medium" style="background: #ffffff; color: #475569; border: 1px solid #e2e8f0; padding: 6px 10px;">
                                        <i class="ri-edit-line me-1"></i>Dapat Diubah Admin
                                    </span>
                                    <span class="ps-badge ps-badge-ringan" id="ed-kat-poin" style="min-width: 0; height: 28px;">-</span>
                                </div>
                            </div>
                            <div class="ps-detail-section-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-5">
                                        <label for="ed-kategori-id" class="ps-label">Jenis Pelanggaran <span class="text-danger">*</span></label>
                                        <select name="kategori_pelanggaran_id" id="ed-kategori-id"
                                            class="form-select ps-input @error('kategori_pelanggaran_id') is-invalid @enderror" required>
                                            <option value="" data-kategori="" data-poin="0" data-sanksi="-">Pilih jenis pelanggaran...</option>
                                            @foreach ($kategoris as $kat)
                                                <option value="{{ $kat->id }}"
                                                    data-kategori="{{ $kat->kategori }}"
                                                    data-poin="{{ $kat->bobot_poin }}"
                                                    data-sanksi="{{ $kat->sanksi_tindakan ?? '-' }}"
                                                    {{ (string) old('kategori_pelanggaran_id') === (string) $kat->id ? 'selected' : '' }}>
                                                    {{ $kat->nama_pelanggaran }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_pelanggaran_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="ed-pelapor" class="ps-label">Dilaporkan oleh <span class="text-danger">*</span></label>
                                        <input type="text" name="dilaporkan_oleh" id="ed-pelapor"
                                            class="form-control ps-input @error('dilaporkan_oleh') is-invalid @enderror"
                                            value="{{ old('dilaporkan_oleh') }}" required>
                                        @error('dilaporkan_oleh')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label for="ed-bobot-poin" class="ps-label">Bobot Poin</label>
                                        <div class="ps-poin-wrap">
                                            <input type="text" id="ed-bobot-poin" class="form-control ps-input ps-input-readonly" value="0" readonly>
                                            <span class="ps-poin-suffix">Poin</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="ed-durasi" class="ps-label">Detail / Durasi Pelanggaran</label>
                                    <textarea name="detail_durasi" id="ed-durasi" rows="3"
                                        class="form-control ps-textarea @error('detail_durasi') is-invalid @enderror"
                                        placeholder="Tuliskan detail atau durasi pelanggaran...">{{ old('detail_durasi') }}</textarea>
                                    @error('detail_durasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="ed-bukti-file" class="ps-label">Bukti Lampiran</label>
                                    <div id="ed-bukti-wrap" class="ps-bukti-card mb-3 d-none">
                                        <div class="ps-bukti-preview" id="ed-bukti-preview"></div>
                                        <div class="ps-bukti-meta">
                                            <div class="fw-semibold text-dark small" id="ed-bukti-nama">-</div>
                                            <a href="#" id="ed-bukti-link" target="_blank" rel="noopener"
                                                class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                                                Buka Ukuran Penuh <i class="ri-external-link-line ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <input type="file" name="bukti_file" id="ed-bukti-file"
                                        class="d-none @error('bukti_file') is-invalid @enderror"
                                        accept=".jpg,.jpeg,.png,.pdf">
                                    <div class="ps-file-picker" id="ed-bukti-picker" role="button" tabindex="0">
                                        <div class="ps-file-picker-left">
                                            <div class="ps-file-picker-icon">
                                                <i class="ri-upload-cloud-2-line"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="ps-file-picker-name" id="ed-bukti-picker-name">Unggah lampiran bukti baru</div>
                                                <div class="ps-file-picker-hint">Opsional &bull; Format JPG, PNG, atau PDF (maks. 5 MB)</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="ps-file-picker-btn">
                                                <i class="ri-folder-open-line"></i> Pilih File
                                            </span>
                                            <button type="button" class="ps-file-clear-btn d-none" id="ed-bukti-clear" title="Batalkan file terpilih">
                                                <i class="ri-close-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @error('bukti_file')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 3. Riwayat Frekuensi & Rekomendasi Sistem --}}
                        <div class="ps-detail-section">
                            <div class="ps-detail-section-head">
                                <h6 class="ps-detail-section-title">Riwayat Frekuensi &amp; Rekomendasi Sistem</h6>
                            </div>
                            <div class="ps-detail-section-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="ps-meta-label">Frekuensi Jenis</div>
                                        <div class="ps-meta-value" id="ed-frek-jenis">-</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ps-meta-label">Frekuensi Total</div>
                                        <div class="ps-meta-value" id="ed-frek-total">-</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="ps-meta-label">Rekomendasi Sistem</div>
                                        <div class="ps-meta-value">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 4. Status & Tindak Lanjut --}}
                        <div class="ps-detail-section">
                            <div class="ps-detail-section-head">
                                <h6 class="ps-detail-section-title">Status &amp; Tindak Lanjut</h6>
                                <span class="ps-badge ps-badge-tanggungan" id="ed-status-badge" style="min-width: 0; height: 28px;">-</span>
                            </div>
                            <div class="ps-detail-section-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-5">
                                        <label for="ed-status" class="ps-label">Status Pelanggaran <span class="text-danger">*</span></label>
                                        <select name="status" id="ed-status"
                                            class="form-select ps-input @error('status') is-invalid @enderror" required>
                                            <option value="Masih Tanggungan" {{ old('status') === 'Masih Tanggungan' ? 'selected' : '' }}>Masih Tanggungan</option>
                                            <option value="Sudah Selesai" {{ old('status') === 'Sudah Selesai' ? 'selected' : '' }}>Sudah Selesai</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-7">
                                        <label for="ed-sanksi" class="ps-label">Sanksi / Tindak Lanjut (Master Kategori)</label>
                                        <input type="text" id="ed-sanksi" class="form-control ps-input ps-input-readonly" value="-" readonly>
                                    </div>
                                </div>

                                <div>
                                    <label for="ed-catatan" class="ps-label">Catatan Admin / Kepala Magang</label>
                                    <textarea name="catatan_kepala_magang" id="ed-catatan" rows="3"
                                        class="form-control ps-textarea @error('catatan_kepala_magang') is-invalid @enderror"
                                        placeholder="Tuliskan catatan atau arahan untuk siswa...">{{ old('catatan_kepala_magang') }}</textarea>
                                    @error('catatan_kepala_magang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <small class="text-muted d-none d-sm-inline">
                            <i class="ri-information-line me-1"></i>Perubahan akan langsung memperbarui data pelanggaran siswa.
                        </small>
                        <div class="d-flex align-items-center gap-2 ms-auto">
                            <button type="button" class="btn-ps-cancel" id="edit-detail-btn-cancel">Batal</button>
                            <button type="submit" class="btn-ps-save">
                                <i class="ri-check-line me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('admin.components.delete-pelanggaran-modal')
    @include('admin.components.custom-select-component')
@endsection

@section('script')
    <script>
        (function () {
            const storeUrl = @json(route('administrator.pelanggaran-siswa.store'));
            const defaultReporter = @json(auth()->user()->name ?? 'Admin');
            const today = @json(now()->format('Y-m-d'));

            const modalEl = document.getElementById('modal-pelanggaran');
            const modal = new bootstrap.Modal(modalEl);
            const form = document.getElementById('form-pelanggaran');
            const kategoriSelect = document.getElementById('kategori_pelanggaran_id');
            let createDatePicker = null;

            function openCreateModal() {
                form.action = storeUrl;
                document.getElementById('student_id').value = '';
                document.getElementById('dilaporkan_oleh').value = defaultReporter;
                kategoriSelect.value = '';
                if (createDatePicker) {
                    createDatePicker.setDate(today, true);
                } else {
                    document.getElementById('tanggal_pelanggaran').value = today;
                }
                document.getElementById('status').value = 'Masih Tanggungan';
                document.getElementById('detail_durasi').value = '';
                modal.show();
            }

            document.getElementById('btn-open-create').addEventListener('click', openCreateModal);
            document.querySelectorAll('.btn-open-create-empty').forEach(function (btn) {
                btn.addEventListener('click', openCreateModal);
            });

            // Modal Detail & Edit (1 modal dengan 2 mode: view & edit)
            const detailModalEl = document.getElementById('modal-detail');
            const detailModal = new bootstrap.Modal(detailModalEl);
            const editDetailForm = document.getElementById('form-edit-detail');
            const edKategoriSelect = document.getElementById('ed-kategori-id');
            const edStatusSelect = document.getElementById('ed-status');

            const detailTitleEl = document.getElementById('modalDetailTitle');
            const detailSubtitleEl = document.getElementById('modalDetailSubtitle');
            const detailHeaderIcon = document.getElementById('detail-header-icon');
            const viewActionsEl = document.getElementById('detail-view-actions');
            const editActionsEl = document.getElementById('detail-edit-actions');
            const viewBodyEl = document.getElementById('detail-view-body');
            const viewFooterEl = document.getElementById('detail-view-footer');

            let currentDetail = null;
            let detailOpenedAs = 'view';

            const edBuktiFileInput = document.getElementById('ed-bukti-file');
            const edBuktiPicker = document.getElementById('ed-bukti-picker');
            const edBuktiPickerName = document.getElementById('ed-bukti-picker-name');
            const edBuktiClearBtn = document.getElementById('ed-bukti-clear');

            function resetEditBuktiPicker() {
                edBuktiFileInput.value = '';
                edBuktiPickerName.textContent = 'Unggah lampiran bukti baru';
                edBuktiClearBtn.classList.add('d-none');
            }

            edBuktiPicker.addEventListener('click', function (e) {
                if (e.target.closest('#ed-bukti-clear')) return;
                edBuktiFileInput.click();
            });

            edBuktiPicker.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    edBuktiFileInput.click();
                }
            });

            edBuktiFileInput.addEventListener('change', function () {
                const file = edBuktiFileInput.files && edBuktiFileInput.files[0];
                if (file) {
                    edBuktiPickerName.textContent = file.name;
                    edBuktiClearBtn.classList.remove('d-none');
                } else {
                    resetEditBuktiPicker();
                }
            });

            edBuktiClearBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                resetEditBuktiPicker();
            });

            function setDetailMode(mode) {
                const isEdit = mode === 'edit';
                detailTitleEl.textContent = isEdit ? 'Detail & Kelola Pelanggaran' : 'Detail Pelanggaran';
                detailSubtitleEl.textContent = isEdit
                    ? 'Role Admin • Ubah jenis pelanggaran, bukti lampiran, status, dan catatan tindak lanjut.'
                    : 'Role Admin • Ringkasan data pelanggaran peserta magang.';
                detailSubtitleEl.classList.remove('d-none');
                detailHeaderIcon.className = isEdit ? 'ri-edit-box-line fs-18' : 'ri-file-text-line fs-18';

                viewActionsEl.classList.toggle('d-none', isEdit);
                editActionsEl.classList.toggle('d-none', !isEdit);
                viewBodyEl.classList.toggle('d-none', isEdit);
                viewFooterEl.classList.toggle('d-none', isEdit);
                editDetailForm.classList.toggle('d-none', !isEdit);
            }

            function syncEditKategoriUI() {
                const opt = edKategoriSelect.options[edKategoriSelect.selectedIndex];
                const kat = opt ? (opt.dataset.kategori || '') : '';
                const poin = opt ? (opt.dataset.poin || '0') : '0';
                const sanksi = opt ? (opt.dataset.sanksi || '-') : '-';

                document.getElementById('ed-bobot-poin').value = poin;
                document.getElementById('ed-sanksi').value = sanksi;

                const badge = document.getElementById('ed-kat-poin');
                badge.textContent = (kat || '-') + ' • ' + poin + ' Poin';
                badge.classList.remove('ps-badge-ringan', 'ps-badge-sedang', 'ps-badge-berat');
                badge.classList.add(kat === 'Ringan' ? 'ps-badge-ringan' : (kat === 'Sedang' ? 'ps-badge-sedang' : 'ps-badge-berat'));
            }

            function syncEditStatusBadge() {
                const val = edStatusSelect.value;
                const badge = document.getElementById('ed-status-badge');
                badge.textContent = val;
                badge.classList.remove('ps-badge-selesai', 'ps-badge-tanggungan');
                badge.classList.add(val === 'Sudah Selesai' ? 'ps-badge-selesai' : 'ps-badge-tanggungan');
            }

            edKategoriSelect.addEventListener('change', syncEditKategoriUI);
            edStatusSelect.addEventListener('change', syncEditStatusBadge);

            function renderBuktiPreview(previewEl, url, nama) {
                previewEl.innerHTML = '';
                if (/\.(jpe?g|png|gif|webp)$/i.test(url)) {
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = nama || 'Bukti Pelanggaran';
                    previewEl.appendChild(img);
                } else {
                    previewEl.innerHTML = '<i class="ri-file-text-line" style="font-size: 36px;"></i><span class="small mt-2">Lampiran dokumen</span>';
                }
            }

            function populateDetailModal(d) {
                currentDetail = d;

                // Populate View mode
                document.getElementById('det-nama').textContent = d.nama;
                document.getElementById('det-tanggal').textContent = d.tanggal_fmt;
                document.getElementById('det-divisi').textContent = d.divisi;
                document.getElementById('det-tim').textContent = d.tim;
                document.getElementById('det-status-magang').textContent = d.status_magang;

                const katBadge = document.getElementById('det-kat-poin');
                katBadge.textContent = d.kategori + ' • ' + d.bobot_poin + ' Poin';
                katBadge.classList.remove('ps-badge-ringan', 'ps-badge-sedang', 'ps-badge-berat');
                katBadge.classList.add(d.kategori === 'Ringan' ? 'ps-badge-ringan' : (d.kategori === 'Sedang' ? 'ps-badge-sedang' : 'ps-badge-berat'));

                document.getElementById('det-jenis').textContent = d.jenis;
                document.getElementById('det-pelapor').textContent = d.dilaporkan_oleh;
                document.getElementById('det-durasi').textContent = d.detail_durasi;

                const bEmpty = document.getElementById('det-bukti-empty');
                const bWrap = document.getElementById('det-bukti-wrap');
                const bPrev = document.getElementById('det-bukti-preview');
                if (d.bukti_url) {
                    bEmpty.classList.add('d-none');
                    bWrap.classList.remove('d-none');
                    document.getElementById('det-bukti-nama').textContent = d.bukti_nama;
                    document.getElementById('det-bukti-link').href = d.bukti_url;
                    renderBuktiPreview(bPrev, d.bukti_url, d.bukti_nama);
                } else {
                    bEmpty.classList.remove('d-none');
                    bWrap.classList.add('d-none');
                }

                document.getElementById('det-frek-jenis').textContent = d.frekuensi_jenis;
                document.getElementById('det-frek-total').textContent = d.frekuensi_total;

                const stBadge = document.getElementById('det-status-badge');
                stBadge.textContent = d.status;
                stBadge.classList.remove('ps-badge-selesai', 'ps-badge-tanggungan');
                stBadge.classList.add(d.status === 'Sudah Selesai' ? 'ps-badge-selesai' : 'ps-badge-tanggungan');
                document.getElementById('det-status-text').textContent = d.status;
                document.getElementById('det-catatan').textContent = d.catatan;

                // Populate Edit mode
                editDetailForm.action = d.update_url;
                document.getElementById('edit-form-url').value = d.update_url;
                document.getElementById('edit-student-id').value = d.student_id || '';

                document.getElementById('ed-nama').textContent = d.nama || '-';
                document.getElementById('ed-tanggal').textContent = d.tanggal_fmt || '-';
                document.getElementById('ed-divisi').textContent = d.divisi || '-';
                document.getElementById('ed-tim').textContent = d.tim || '-';
                document.getElementById('ed-status-magang').textContent = d.status_magang || '-';

                edKategoriSelect.value = d.kategori_id || '';
                edKategoriSelect.dispatchEvent(new Event('change'));
                document.getElementById('ed-pelapor').value = d.dilaporkan_oleh || defaultReporter;
                document.getElementById('ed-durasi').value = d.raw_detail || '';
                edStatusSelect.value = d.status || 'Masih Tanggungan';
                edStatusSelect.dispatchEvent(new Event('change'));
                document.getElementById('ed-catatan').value = d.raw_catatan || '';
                resetEditBuktiPicker();

                document.getElementById('ed-frek-jenis').textContent = d.frekuensi_jenis || '-';
                document.getElementById('ed-frek-total').textContent = d.frekuensi_total || '-';

                const edBuktiWrap = document.getElementById('ed-bukti-wrap');
                if (d.bukti_url) {
                    edBuktiWrap.classList.remove('d-none');
                    document.getElementById('ed-bukti-nama').textContent = d.bukti_nama || 'Lampiran';
                    document.getElementById('ed-bukti-link').href = d.bukti_url;
                    renderBuktiPreview(document.getElementById('ed-bukti-preview'), d.bukti_url, d.bukti_nama);
                } else {
                    edBuktiWrap.classList.add('d-none');
                }

                syncEditKategoriUI();
                syncEditStatusBadge();
            }

            document.querySelectorAll('.btn-detail').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    detailOpenedAs = 'view';
                    populateDetailModal(JSON.parse(btn.dataset.detail));
                    setDetailMode('view');
                    detailModal.show();
                });
            });

            document.querySelectorAll('.btn-edit').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    detailOpenedAs = 'edit';
                    populateDetailModal(JSON.parse(btn.dataset.detail));
                    setDetailMode('edit');
                    detailModal.show();
                });
            });

            // Switch in-place dari Show ke Edit di modal yang sama
            document.getElementById('detail-btn-edit').addEventListener('click', function () {
                if (!currentDetail) return;
                setDetailMode('edit');
            });

            // Batal di mode Edit: kembali ke Show jika awalnya dari Show, atau tutup modal jika dari tombol Edit baris
            document.getElementById('edit-detail-btn-cancel').addEventListener('click', function () {
                if (detailOpenedAs === 'view' && currentDetail) {
                    setDetailMode('view');
                } else {
                    detailModal.hide();
                }
            });

            function openDeleteFromDetail() {
                if (!currentDetail) return;
                const payload = {
                    url: currentDetail.delete_url,
                    title: 'Hapus Pelanggaran Siswa',
                    subtitle: 'Konfirmasi penghapusan catatan pelanggaran siswa.',
                    confirmText: 'Apakah Anda yakin ingin menghapus data pelanggaran siswa berikut?',
                    description: 'Data pelanggaran beserta lampiran bukti terkait akan dihapus permanen dan tidak dapat dikembalikan.',
                    name: currentDetail.nama || '-',
                    badge: currentDetail.kategori || '',
                    detail: currentDetail.jenis || '-',
                    meta: [
                        { label: 'Tanggal Pelanggaran', icon: 'ri-calendar-line', text: currentDetail.tanggal_fmt || '-' },
                        { label: 'Bobot Poin', icon: 'ri-scales-3-line', text: (currentDetail.bobot_poin ?? 0) + ' Poin' }
                    ]
                };
                detailModalEl.addEventListener('hidden.bs.modal', function () {
                    window.openDeletePelanggaranModal(payload);
                }, { once: true });
                detailModal.hide();
            }

            document.getElementById('detail-btn-delete').addEventListener('click', openDeleteFromDetail);
            document.getElementById('edit-detail-btn-delete').addEventListener('click', openDeleteFromDetail);

            document.querySelectorAll('.btn-delete').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    window.openDeletePelanggaranModal({
                        url: btn.dataset.url,
                        title: 'Hapus Pelanggaran Siswa',
                        subtitle: 'Konfirmasi penghapusan catatan pelanggaran siswa.',
                        confirmText: 'Apakah Anda yakin ingin menghapus data pelanggaran siswa berikut?',
                        description: 'Data pelanggaran beserta lampiran bukti terkait akan dihapus permanen dan tidak dapat dikembalikan.',
                        name: btn.dataset.name || '-',
                        badge: btn.dataset.kategori || '',
                        detail: btn.dataset.jenis || '-',
                        meta: [
                            { label: 'Tanggal Pelanggaran', icon: 'ri-calendar-line', text: btn.dataset.tanggal || '-' },
                            { label: 'Bobot Poin', icon: 'ri-scales-3-line', text: (btn.dataset.poin || 0) + ' Poin' }
                        ]
                    });
                });
            });

            // Import 3-Step Modal Logic (pure FE)
            const importModalEl = document.getElementById('modal-import');
            const importFileInput = document.getElementById('import_file');
            const impDropzone = document.getElementById('imp-dropzone');
            const impHeadIconWrap = document.getElementById('imp-head-icon-wrap');
            const impHeadIcon = document.getElementById('imp-head-icon');
            const impHeadTitle = document.getElementById('modalImportTitle');
            const impHeadSub = document.getElementById('imp-head-subtitle');
            const impStep1 = document.getElementById('imp-step-1');
            const impStep2 = document.getElementById('imp-step-2');
            const impStep3 = document.getElementById('imp-step-3');
            const impDot1 = document.getElementById('imp-dot-1');
            const impDot2 = document.getElementById('imp-dot-2');
            const impDot3 = document.getElementById('imp-dot-3');
            const impLine1 = document.getElementById('imp-line-1');
            const impLine2 = document.getElementById('imp-line-2');
            const impLabel2 = document.getElementById('imp-label-2');
            const impPanel1 = document.getElementById('imp-panel-1');
            const impPanel2 = document.getElementById('imp-panel-2');
            const impPanel3 = document.getElementById('imp-panel-3');
            const impFooter1 = document.getElementById('imp-footer-1');
            const impFooter2 = document.getElementById('imp-footer-2');
            const impFooter3 = document.getElementById('imp-footer-3');
            const impSubmitBtn = document.getElementById('imp-btn-submit');

            function setImportStep(step) {
                impPanel1.classList.toggle('d-none', step !== 1);
                impPanel2.classList.toggle('d-none', step !== 2);
                impPanel3.classList.toggle('d-none', step !== 3);
                impFooter1.classList.toggle('d-none', step !== 1);
                impFooter2.classList.toggle('d-none', step !== 2);
                impFooter3.classList.toggle('d-none', step !== 3);

                [impStep1, impStep2, impStep3].forEach(function (s) { s.classList.remove('is-active', 'is-done'); });
                impLine1.classList.toggle('is-done', step >= 2);
                impLine2.classList.toggle('is-done', step >= 3);

                if (step === 1) {
                    impHeadTitle.textContent = 'Import Data Pelanggaran';
                    impHeadSub.textContent = 'Unggah file Excel atau CSV untuk menambahkan data sekaligus.';
                    impHeadIconWrap.style.background = '#eef2ff';
                    impHeadIconWrap.style.borderColor = '#c7d2fe';
                    impHeadIconWrap.style.color = '#4b3bc4';
                    impHeadIcon.className = 'ri-upload-2-line fs-18';
                    impStep1.classList.add('is-active');
                    impDot1.innerHTML = '1';
                    impDot2.innerHTML = '2';
                    impDot3.innerHTML = '3';
                    impLabel2.textContent = 'Pratinjau & Validasi';
                } else if (step === 2) {
                    impHeadTitle.textContent = 'Import Data Pelanggaran';
                    impHeadSub.textContent = 'Pastikan file sudah sesuai sebelum memulai import.';
                    impHeadIconWrap.style.background = '#eef2ff';
                    impHeadIconWrap.style.borderColor = '#c7d2fe';
                    impHeadIconWrap.style.color = '#4b3bc4';
                    impHeadIcon.className = 'ri-upload-2-line fs-18';
                    impStep1.classList.add('is-done');
                    impStep2.classList.add('is-active');
                    impDot1.innerHTML = '<i class="ri-check-line"></i>';
                    impDot2.innerHTML = '2';
                    impDot3.innerHTML = '3';
                    impLabel2.textContent = 'File Siap';
                } else {
                    impHeadTitle.textContent = 'Import Data Selesai';
                    impHeadSub.textContent = 'Data pelanggaran berhasil tersimpan dan aktif di sistem.';
                    impHeadIconWrap.style.background = '#ecfdf5';
                    impHeadIconWrap.style.borderColor = '#a7f3d0';
                    impHeadIconWrap.style.color = '#059669';
                    impHeadIcon.className = 'ri-check-line fs-18';
                    impStep1.classList.add('is-done');
                    impStep2.classList.add('is-done');
                    impStep3.classList.add('is-done');
                    impDot1.innerHTML = '<i class="ri-check-line"></i>';
                    impDot2.innerHTML = '<i class="ri-check-line"></i>';
                    impDot3.innerHTML = '<i class="ri-check-line"></i>';
                    impLabel2.textContent = 'File Siap';
                }
            }

            function handleSelectedImportFile(file) {
                if (!file) return;
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                const isValidExt = ext === 'xlsx' || ext === 'csv';
                const isValidSize = file.size <= 5 * 1024 * 1024;
                const isValid = isValidExt && isValidSize;
                const sizeText = file.size < 1048576
                    ? Math.max(1, Math.round(file.size / 1024)) + ' KB'
                    : (file.size / 1048576).toFixed(2) + ' MB';

                const card = document.getElementById('imp-file-card');
                const meta = document.getElementById('imp-file-meta');
                card.classList.toggle('is-invalid', !isValid);
                document.getElementById('imp-file-name').textContent = file.name;

                if (isValid) {
                    meta.style.color = '#059669';
                    meta.innerHTML = '<i class="ri-checkbox-circle-line me-1"></i>' + sizeText + ' &bull; Format .' + ext + ' valid &amp; siap diimport';
                } else {
                    meta.style.color = '#dc2626';
                    meta.innerHTML = '<i class="ri-error-warning-line me-1"></i>' + sizeText + ' &bull; ' + (!isValidExt ? 'Format tidak didukung (wajib .xlsx / .csv)' : 'Ukuran melebihi 5 MB');
                }

                impSubmitBtn.disabled = !isValid;
                setImportStep(2);
            }

            if (importFileInput) {
                importFileInput.addEventListener('change', function () {
                    if (this.files && this.files[0]) {
                        handleSelectedImportFile(this.files[0]);
                    }
                });
            }

            if (impDropzone) {
                ['dragenter', 'dragover'].forEach(function (ev) {
                    impDropzone.addEventListener(ev, function (e) {
                        e.preventDefault();
                        impDropzone.classList.add('is-dragover');
                    });
                });
                ['dragleave', 'drop'].forEach(function (ev) {
                    impDropzone.addEventListener(ev, function (e) {
                        e.preventDefault();
                        impDropzone.classList.remove('is-dragover');
                    });
                });
                impDropzone.addEventListener('drop', function (e) {
                    const files = e.dataTransfer && e.dataTransfer.files;
                    if (files && files[0]) {
                        const dt = new DataTransfer();
                        dt.items.add(files[0]);
                        importFileInput.files = dt.files;
                        handleSelectedImportFile(files[0]);
                    }
                });
            }

            document.getElementById('imp-btn-remove').addEventListener('click', function () {
                importFileInput.value = '';
                setImportStep(1);
            });
            document.getElementById('imp-btn-change').addEventListener('click', function () {
                importFileInput.value = '';
                importFileInput.click();
            });
            document.getElementById('imp-btn-again').addEventListener('click', function () {
                importFileInput.value = '';
                setImportStep(1);
            });

            @if ($hasImportResult)
                setImportStep(3);
                bootstrap.Modal.getOrCreateInstance(importModalEl).show();
            @endif

            window.addEventListener('load', function () {
                const dateEl = document.getElementById('ps-date-picker');
                const dateFromEl = document.getElementById('ps-date-from');
                const dateToEl = document.getElementById('ps-date-to');
                const filterForm = document.getElementById('ps-filter-form');
                const createDateEl = document.getElementById('tanggal_pelanggaran');

                if (typeof flatpickr === 'function') {
                    if (dateEl) {
                        const fp = flatpickr(dateEl, {
                            mode: 'range',
                            dateFormat: 'Y-m-d',
                            altInput: false,
                            defaultDate: [dateFromEl.value, dateToEl.value].filter(Boolean),
                            onClose: function (selectedDates) {
                                if (selectedDates.length === 1) {
                                    const d = fp.formatDate(selectedDates[0], 'Y-m-d');
                                    dateFromEl.value = d;
                                    dateToEl.value = d;
                                    filterForm.submit();
                                } else if (selectedDates.length === 2) {
                                    dateFromEl.value = fp.formatDate(selectedDates[0], 'Y-m-d');
                                    dateToEl.value = fp.formatDate(selectedDates[1], 'Y-m-d');
                                    filterForm.submit();
                                }
                            }
                        });
                        document.getElementById('ps-date-trigger').addEventListener('click', function () {
                            fp.open();
                        });
                    }

                    if (createDateEl) {
                        createDatePicker = flatpickr(createDateEl, {
                            dateFormat: 'Y-m-d',
                            altInput: true,
                            altFormat: 'd M Y',
                            altInputClass: 'form-control ps-input',
                            defaultDate: createDateEl.value || today
                        });
                    }
                }
            });

            @if ($errors->has('file'))
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-import')).show();
            @elseif ($errors->any())
                (function () {
                    const isEdit = @json(old('_form_mode') === 'edit') && document.getElementById('edit-form-url').value;
                    if (isEdit) {
                        detailOpenedAs = 'edit';
                        setDetailMode('edit');
                        syncEditKategoriUI();
                        syncEditStatusBadge();
                        detailModal.show();
                    } else {
                        modal.show();
                    }
                })();
            @endif
        })();
    </script>
@endsection
