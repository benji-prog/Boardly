// Fetch-alapú API kliens. Minden kérés a /api előtag alá megy; fejlesztés közben a Vite továbbítja a Laravelnek.
// A bejelentkezést a szerver munkamenet-sütije tartja meg, a módosító kéréseket CSRF-token védi.
import { auth, clearSession } from './stores/auth'
import { i18n } from './i18n'

export class ApiError extends Error {
  constructor(status, data) {
    super(data?.message || `Request failed (${status})`)
    this.status = status
    this.errors = data?.errors || {}
  }
}

/** A Laravel az XSRF-TOKEN sütiben küldi a CSRF-tokent; a módosító kérések fejlécben adják vissza. */
function xsrfToken() {
  const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]*)/)
  return match ? decodeURIComponent(match[1]) : null
}

async function send(path, method, body) {
  const headers = { Accept: 'application/json', 'Accept-Language': i18n.locale }
  if (body !== undefined) headers['Content-Type'] = 'application/json'
  if (method !== 'GET') {
    // Az első módosító kérés előtt egy egyszerű lekérdezés hozza létre a CSRF-sütit.
    if (!xsrfToken()) await fetch('/api/status', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
    headers['X-XSRF-TOKEN'] = xsrfToken() || ''
  }
  return fetch(`/api${path}`, {
    method,
    headers,
    credentials: 'same-origin',
    body: body !== undefined ? JSON.stringify(body) : undefined,
  })
}

export async function api(path, { method = 'GET', body } = {}) {
  let res = await send(path, method, body)
  // 419: lejárt CSRF-token (például hosszú szünet után) – egyszer újrapróbáljuk friss tokennel.
  if (res.status === 419) {
    await fetch('/api/status', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
    res = await send(path, method, body)
  }

  if (res.status === 204) return null
  const data = await res.json().catch(() => null)

  if (!res.ok) {
    if (res.status === 401 && auth.user) clearSession()
    throw new ApiError(res.status, data)
  }
  return data
}

/** Első validációs hibaüzenet egy mezőhöz. */
export function fieldError(err, field) {
  return err?.errors?.[field]?.[0] || ''
}
