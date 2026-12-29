# Changelog

## 1.0.4 (2026-12-29)

- New look: a drop zone with an icon, and a card for every file with its state, progress bar and buttons.
- `--fhu-accent` sets the accent color, `data-hint` (or the `hint` text) adds a second line to the drop zone.
- Faster uploads: more parts are sent at once from the start.
- Animations stay off for visitors who ask their system for less motion.

## 1.0.3 (2026-12-26)

- Finishing is asked for again for up to 15 minutes, so a saved file is not shown as failed; Retry then asks for the result instead of sending the file again.
- A full encoding queue is waited out, and a token that expired before the start is fetched once more.
- Files that are not videos answer with their page and no player address. Dropped files that do not match `data-accept` (default `video/*`) are refused.
- A second address takes over when the first does not answer. A file that fails stops all its requests.
- Two files are sent at once, the others wait.
- Cancel and Retry for every file, an `AbortSignal` in the JavaScript API, clear states, and a warning before leaving the page.
- Works with keyboard and screen readers, all texts can be replaced, and right to left layouts are followed.
- Upload tokens take videos only, so visitors cannot store other files in your account. Add `files=1` to the token request to allow every kind of file.

## 1.0.2 (2026-12-25)

- The default upload address is on the API host, `https://api.filehost.net` (was `https://filehost.net`). An address given by the upload token is used as before.

## 1.0.1 (2026-12-13)

- Faster uploads: every chunk of an upload goes to one address (index in `X-Chunk-Index`), so the browser asks the CORS preflight once per upload instead of before every chunk; the first chunk goes alone until it is under way, then 3 chunks are in flight, up to 8 on a fast connection.

## 1.0.0 (2026-12-06)

- First release: drop-in element, `FileHostUploader.upload()`, chunked uploads with retries, browser upload tokens.
