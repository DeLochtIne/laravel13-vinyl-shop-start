import { toastManager, confirmManager, registerNotificationMagics } from './notifications';

Alpine.data('toastManager',   toastManager);
Alpine.data('confirmManager', confirmManager);
registerNotificationMagics();

window.Alpine = Alpine;
