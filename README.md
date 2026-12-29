# FileHost.net upload widget

Let visitors of your site upload videos straight to your [FileHost.net](https://filehost.net) account. One script, no dependencies, resumable chunked uploads, and your API key never reaches the browser.

<picture>
  <source media="(prefers-color-scheme: dark)" srcset=".github/screenshots/uploading-dark.png">
  <img src=".github/screenshots/uploading-light.png" alt="The widget on a page: a drop zone, one video done, two uploading with progress bars and one waiting">
</picture>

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
| `data-accept` | File types taken, as in `<input accept>` (default `video/*`). Other types than videos also need a token made with `files=1` |
| `data-messages` | JSON with your own texts |

Events on the element: `filehost:uploaded` (`detail`: `{code, kind, watch_url, embed_url}`) and `filehost:error` (`detail`: `{file, message}`).

### Texts

Replace any of them with `data-messages` or the `messages` option: `label`, `waiting`, `waitingQueue`, `uploading` (`{percent}`, `{size}`), `finishing`, `done`, `failed` (`{message}`), `canceled`, `cancel`, `retry`, `cancelFile` and `retryFile` (`{name}`, read by screen readers), `notAccepted`, `missingToken`, `noToken`, `tokenNotJson`, `startFailed`, `uploadFailed`, `connectionLost`, `unconfirmed`. Messages sent by FileHost.net are shown as they are. The layout follows the `dir` of your page, right to left included.

## Security

- Never put your API key in a page. Hand out tokens only to visitors you trust (signed in, rate limited).
- Use `fld_id` to keep visitor uploads in their own folder and a short `ttl`.
- Revoking the key in Settings > API Access ends all of its tokens at once.

## Browser support

Current Chrome, Edge, Firefox and Safari. Two files are sent at once and the others wait. Each goes up in chunks (up to 8 at a time on a fast connection) that are retried with backoff, over a second address when the first cannot be reached. When the account's encoding queue is full, the widget waits and starts on its own.

## License

MIT. See [LICENSE](LICENSE).
