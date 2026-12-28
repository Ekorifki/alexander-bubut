import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import QRCode from 'qrcode';

window.Alpine = Alpine;
window.QRCode = QRCode;
window.refreshIcons = () => {
  requestAnimationFrame(() => {
    createIcons({ icons });
  });
};

document.addEventListener('DOMContentLoaded', () => {
  window.refreshIcons();
});

Alpine.start();
