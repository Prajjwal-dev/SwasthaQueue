import './bootstrap';
import qrcode from 'qrcode-generator';
import { Html5QrcodeScanner } from 'html5-qrcode';

window.renderLocalQr = function renderLocalQr(targetId, value, options = {}) {
    const target = document.getElementById(targetId);
    if (!target || !value) {
        return;
    }

    try {
        const qr = qrcode(0, 'M');
        qr.addData(value);
        qr.make();

        const size = options.size || 220;
        target.innerHTML = qr.createSvgTag({
            cellSize: Math.max(2, Math.floor(size / qr.getModuleCount())),
            margin: options.margin ?? 4,
            scalable: true,
        });

        const svg = target.querySelector('svg');
        if (svg) {
            svg.setAttribute('role', 'img');
            svg.setAttribute('aria-label', 'Queue status QR code');
            svg.classList.add('w-full', 'h-full');
        }
    } catch (error) {
        target.innerHTML = '<p class="text-xs text-gray-500 break-all">QR unavailable. Use the link below.</p>';
    }
};

window.Html5QrcodeScanner = Html5QrcodeScanner;
