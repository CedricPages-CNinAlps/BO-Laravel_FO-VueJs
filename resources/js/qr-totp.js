// S10 : QR code de la double authentification, dessiné dans le navigateur (la clé ne part vers aucun service externe).
import QRCode from 'qrcode';

const zone = document.getElementById('qr-totp');
if (zone) {
    QRCode.toString(zone.dataset.lien, {type: 'svg', margin: 1, width: 200}).then(svg => { zone.innerHTML = svg; });
}
