# FileHost.net upload widget

Let visitors of your site upload videos straight to your [FileHost.net](https://filehost.net) account. One script, no dependencies, resumable chunked uploads, and your API key never reaches the browser.

## How it works

1. Your server asks FileHost.net for a **browser upload token** with your API key: `GET https://api.filehost.net/upload/token` (optional `fld_id` for a folder, `ttl` 60 to 86400 seconds, default 3600). It takes videos only; `files=1` allows every kind of file.
2. The page gets the token from your server and uploads with it. The token only allows uploads, ends when it expires, and stops working when you revoke the key.
3. When a video is uploaded, the widget fires `filehost:uploaded` with `{code, watch_url, embed_url}`.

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
FileHostUploader.upload(file, {
  token: 'fhut_...',                 // from your server
  uploadUrl: 'https://api.filehost.net/uploads/chunked',
  title: 'My video',                 // optional
  onProgress: (sent, total) => {},   // optional
}).then((video) => console.log(video.code, video.watch_url));

FileHostUploader.mount(element);     // turn an element into a drop zone (done automatically for [data-filehost-uploader])
```

| Attribute | Meaning |
|---|---|
| `data-token-url` | Address on your site that returns `{token, upload_url}` (or the full FileHost.net answer) |
| `data-label` | Drop zone text |

Events on the element: `filehost:uploaded` (`detail`: `{code, watch_url, embed_url}`) and `filehost:error` (`detail`: `{file, message}`).

## Security

- Never put your API key in a page. Hand out tokens only to visitors you trust (signed in, rate limited).
- Use `fld_id` to keep visitor uploads in their own folder and a short `ttl`.
- Revoking the key in Settings > API Access ends all of its tokens at once.

## Browser support

Current Chrome, Edge, Firefox and Safari. Uploads are sent in chunks (3 at a time) and retried with backoff.

## License

MIT. See [LICENSE](LICENSE).
