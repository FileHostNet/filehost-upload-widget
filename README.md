# FileHost.net upload widget

![Video uploads on your own site: the widget on a page, one video done and two uploading](.github/screenshots/preview.webp)

Add a drop zone to your page and visitors upload videos straight to your [FileHost.net](https://filehost.net) account, ready to stream and embed.

- **One script tag**, no dependencies, no build step.
- **Large files**: sent in parts, several at a time, and only the missing parts again after a lost connection.
- **Safe**: visitors get a short-lived upload token, your API key stays on your server.
- **Fits your site**: your accent color, your texts, light and dark, right to left, keyboard and screen readers.

| Light | Dark |
|---|---|
| ![The widget on a light page](.github/screenshots/widget-light.webp) | ![The widget on a dark page](.github/screenshots/widget-dark.webp) |

## How it works

1. Your server asks FileHost.net for a **browser upload token** with your API key: `GET https://api.filehost.net/upload/token` (optional `fld_id` for a folder, `ttl` 60 to 86400 seconds, default 3600). It takes videos only; `files=1` allows every kind of file.
2. The page gets the token from your server and uploads with it. The token only allows uploads, ends when it expires, and stops working when you revoke the key.
3. When a file is uploaded, the widget fires `filehost:uploaded` with `{code, kind, watch_url, embed_url}`. A file that is not a video (`kind: 'file'`) has the address of its page in `watch_url` and an empty `embed_url`.

## Quick start

Server (PHP, see [examples/token.php](examples/token.php); Node.js: [examples/token-node.mjs](examples/token-node.mjs)):

```php
// returns {"token": "fhut_...", "upload_url": "https://api.filehost.net/uploads/chunked"}
```

Page ([examples/index.html](examples/index.html)):

```html
<div data-filehost-uploader data-token-url="/token.php"></div>
<script src="https://filehost.net/assets/js/filehost-uploader.js" defer></script>
<script>
document.addEventListener('filehost:uploaded', function (e) {
  console.log(e.detail.code, e.detail.watch_url, e.detail.embed_url);
});
</script>
```

Use the hosted script above, or ship `filehost-uploader.js` from this repository with your site.

## JavaScript API

```js
const controller = new AbortController();

FileHostUploader.upload(file, {
  token: 'fhut_...',                 // from your server
  uploadUrl: 'https://api.filehost.net/uploads/chunked',
  title: 'My video',                 // optional
  signal: controller.signal,         // optional, abort() cancels the upload
  onProgress: (sent, total) => {},   // optional
  onState: (state) => {},            // optional: 'waiting', 'uploading', 'finishing'
}).then((video) => console.log(video.code, video.watch_url));

FileHostUploader.mount(element, { messages: {} }); // turn an element into a drop zone (done automatically for [data-filehost-uploader])
```

Instead of `token`, `getToken: () => fetch('/token.php').then((r) => r.json())` asks for a token only when the upload starts, and once more when it expired. Once the whole file is sent (`finishing`), aborting does nothing: the file is being saved.

| Attribute | Meaning |
|---|---|
| `data-token-url` | Address on your site that returns `{token, upload_url}` (or the full FileHost.net answer) |
| `data-label` | Drop zone text |
| `data-hint` | A second, smaller line in the drop zone, such as `MP4, MOV, MKV and more, up to 10 GB` |
| `data-accept` | File types taken, as in `<input accept>` (default `video/*`). Other types than videos also need a token made with `files=1` |
| `data-messages` | JSON with your own texts |

Events on the element: `filehost:uploaded` (`detail`: `{code, kind, watch_url, embed_url}`) and `filehost:error` (`detail`: `{file, message}`).

### Colors

The widget takes the text color of your page, so it suits light and dark pages alike. Set the accent color in your CSS:

```css
[data-filehost-uploader] { --fhu-accent: #0a7d4f; }
```

### Texts

Replace any of them with `data-messages` or the `messages` option: `label`, `hint`, `waiting`, `waitingQueue`, `uploading` (`{percent}`, `{size}`), `finishing`, `done`, `failed` (`{message}`), `canceled`, `cancel`, `retry`, `cancelFile` and `retryFile` (`{name}`, read by screen readers), `notAccepted`, `missingToken`, `noToken`, `tokenNotJson`, `startFailed`, `uploadFailed`, `connectionLost`, `unconfirmed`. Messages sent by FileHost.net are shown as they are. The layout follows the `dir` of your page, right to left included.

## Security

- Never put your API key in a page. Hand out tokens only to visitors you trust (signed in, rate limited).
- Use `fld_id` to keep visitor uploads in their own folder and a short `ttl`.
- Revoking the key in Settings > API Access ends all of its tokens at once.

## Browser support

Current Chrome, Edge, Firefox and Safari. Two files are sent at once and the others wait. Each goes up in chunks (up to 8 at a time on a fast connection) that are retried with backoff, over a second address when the first cannot be reached. When the account's encoding queue is full, the widget waits and starts on its own.

## License

MIT. See [LICENSE](LICENSE).
