// Node.js 18+ token endpoint for the upload widget (Express style handler).
// Keep FILEHOST_API_KEY on the server; add your own checks before handing out a token.
export async function filehostToken(req, res) {
  const r = await fetch('https://filehost.net/api/upload/token?ttl=3600', {
    headers: { Authorization: `Bearer ${process.env.FILEHOST_API_KEY}`, Accept: 'application/json' },
  });
  const json = await r.json();
  if (!r.ok || !json.result?.token) {
    res.status(502).json({ error: json.msg || 'Could not get an upload token.' });
    return;
  }
  res.set('Cache-Control', 'no-store').json({ token: json.result.token, upload_url: json.result.upload_url });
}
