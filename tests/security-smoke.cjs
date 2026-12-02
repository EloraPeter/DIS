const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname, '..');
const handler = fs.readFileSync(path.join(root, 'send_email.php'), 'utf8');
const contact = fs.readFileSync(path.join(root, 'contact.html'), 'utf8');

assert.match(handler, /getenv\(['"]RECAPTCHA_SECRET_KEY['"]\)/);
assert.match(handler, /http_response_code\(503\)/);
assert.doesNotMatch(handler, /\$recaptcha_secret\s*=\s*['"][A-Za-z0-9_-]{20,}['"]/i);
assert.match(contact, /formspree\.io/);
assert.doesNotMatch(contact, /send_email\.php/);

console.log('Data Insight Solutions security checks passed.');
