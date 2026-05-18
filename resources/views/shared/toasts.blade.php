@php
    $toastMessages = [];

    foreach (['success', 'error', 'danger', 'warning', 'info', 'status'] as $toastType) {
        if (session()->has($toastType)) {
            $toastMessages[] = [
                'type' => match ($toastType) {
                    'danger' => 'error',
                    'status' => 'info',
                    default => $toastType,
                },
                'message' => session($toastType),
            ];
        }
    }

    if (isset($errors) && $errors->any()) {
        foreach ($errors->all() as $error) {
            $toastMessages[] = [
                'type' => 'error',
                'message' => $error,
            ];
        }
    }
@endphp

<style>
    .app-toast-stack {
        position: fixed;
        right: 18px;
        bottom: 18px;
        z-index: 99999;
        width: min(360px, calc(100vw - 36px));
        pointer-events: none;
    }

    .app-toast {
        display: table;
        width: 100%;
        margin-top: 10px;
        overflow: hidden;
        color: #172033;
        background: #fff;
        border: 1px solid #e6eaf0;
        border-left: 4px solid #2563eb;
        border-radius: 8px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, .16);
        opacity: 0;
        transform: translateY(12px);
        transition: opacity .28s ease, transform .28s ease;
        pointer-events: auto;
    }

    .app-toast.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .app-toast.is-hiding {
        opacity: 0;
        transform: translateY(12px);
    }

    .app-toast-success {
        border-left-color: #16a34a;
    }

    .app-toast-error {
        border-left-color: #dc2626;
    }

    .app-toast-warning {
        border-left-color: #d97706;
    }

    .app-toast-info {
        border-left-color: #2563eb;
    }

    .app-toast-icon,
    .app-toast-body,
    .app-toast-close {
        display: table-cell;
        vertical-align: top;
    }

    .app-toast-icon {
        width: 42px;
        padding: 13px 0 13px 14px;
        font-weight: 800;
        font-size: 15px;
    }

    .app-toast-success .app-toast-icon {
        color: #16a34a;
    }

    .app-toast-error .app-toast-icon {
        color: #dc2626;
    }

    .app-toast-warning .app-toast-icon {
        color: #d97706;
    }

    .app-toast-info .app-toast-icon {
        color: #2563eb;
    }

    .app-toast-body {
        padding: 12px 10px;
    }

    .app-toast-title {
        margin-bottom: 2px;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.25;
    }

    .app-toast-message {
        color: #475467;
        font-size: 13px;
        line-height: 1.4;
        word-break: break-word;
    }

    .app-toast-close {
        width: 34px;
        padding: 8px 8px 0 0;
        text-align: right;
    }

    .app-toast-close button {
        width: 24px;
        height: 24px;
        padding: 0;
        border: 0;
        border-radius: 6px;
        color: #667085;
        background: transparent;
        font-size: 20px;
        line-height: 20px;
        cursor: pointer;
    }

    .app-toast-close button:hover {
        color: #111827;
        background: #f2f4f7;
    }

    @media (max-width: 575px) {
        .app-toast-stack {
            right: 12px;
            bottom: 12px;
            width: calc(100vw - 24px);
        }
    }
</style>

<div id="app-toast-stack" class="app-toast-stack" aria-live="polite" aria-atomic="true"></div>

<script>
    window.appToastMessages = (window.appToastMessages || []).concat(@json($toastMessages));

    (function () {
        if (window.appToastLoaded) {
            return;
        }

        window.appToastLoaded = true;

        const titles = {
            success: 'Success',
            error: 'Error',
            warning: 'Warning',
            info: 'Notice'
        };

        const icons = {
            success: '✓',
            error: '!',
            warning: '!',
            info: 'i'
        };

        function normalizeText(value) {
            return String(value || '').replace(/\s+/g, ' ').trim();
        }

        function removeDuplicateInlineAlerts(messages) {
            const normalizedMessages = messages.map(function (toast) {
                return normalizeText(toast.message);
            }).filter(Boolean);

            if (! normalizedMessages.length) {
                return;
            }

            document.querySelectorAll('.alert').forEach(function (alert) {
                const alertText = normalizeText(alert.innerText || alert.textContent);

                if (normalizedMessages.some(function (message) {
                    return alertText === message || alertText.includes(message);
                })) {
                    alert.remove();
                }
            });
        }

        function hideToast(toast) {
            if (! toast || toast.classList.contains('is-hiding')) {
                return;
            }

            toast.classList.add('is-hiding');
            toast.classList.remove('is-visible');

            setTimeout(function () {
                toast.remove();
            }, 300);
        }

        function createToast(toastData) {
            const stack = document.getElementById('app-toast-stack');

            if (! stack || ! toastData || ! toastData.message) {
                return;
            }

            const type = ['success', 'error', 'warning', 'info'].includes(toastData.type)
                ? toastData.type
                : 'info';

            const toast = document.createElement('div');
            toast.className = 'app-toast app-toast-' + type;
            toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

            toast.innerHTML =
                '<div class="app-toast-icon">' + icons[type] + '</div>' +
                '<div class="app-toast-body">' +
                    '<div class="app-toast-title">' + titles[type] + '</div>' +
                    '<div class="app-toast-message"></div>' +
                '</div>' +
                '<div class="app-toast-close"><button type="button" aria-label="Close notification">&times;</button></div>';

            toast.querySelector('.app-toast-message').textContent = toastData.message;
            toast.querySelector('button').addEventListener('click', function () {
                hideToast(toast);
            });

            stack.appendChild(toast);

            requestAnimationFrame(function () {
                toast.classList.add('is-visible');
            });

            setTimeout(function () {
                hideToast(toast);
            }, toastData.type === 'error' ? 5000 : 3800);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const messages = window.appToastMessages || [];

            removeDuplicateInlineAlerts(messages);
            messages.forEach(createToast);
        });
    })();
</script>
