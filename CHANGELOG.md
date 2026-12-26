# Changelog

## Unreleased

- Upload tokens take videos only, so visitors cannot store other files in your account. Add `files=1` to the token request to allow every kind of file.

## 1.0.2 (2026-12-25)

- The default upload address is on the API host, `https://api.filehost.net` (was `https://filehost.net`). An address given by the upload token is used as before.

## 1.0.1 (2026-12-13)

- Faster uploads: every chunk of an upload goes to one address (index in `X-Chunk-Index`), so the browser asks the CORS preflight once per upload instead of before every chunk; the first chunk goes alone until it is under way, then 3 chunks are in flight, up to 8 on a fast connection.

## 1.0.0 (2026-12-06)

- First release: drop-in element, `FileHostUploader.upload()`, chunked uploads with retries, browser upload tokens.
