# Boardly – kliens (Vue 3 + Vite)

A telepítés és az indítás leírása a [fő README-ben](../README.md) található.

```bash
npm install
npm run dev      # http://localhost:5173
npm run build    # éles build a dist/ mappába
```

## Felépítés

| Mappa / fájl | Tartalom |
| --- | --- |
| `index.html` | Az oldal váza és a favicon hivatkozásai |
| `src/assets/` | A Boardly logója és a favicon |
| `src/main.js` | Belépési pont: betölti a bejelentkezett felhasználót, majd elindítja az alkalmazást |
| `src/router.js` | Útvonalak és a védett oldalak ellenőrzése |
| `src/i18n.js` | Magyar és angol szövegek, nyelvváltás, dátumformázás |
| `src/api.js` | A szerver hívása (`fetch`): munkamenet-süti, CSRF-token, nyelv és a hibák feldolgozása |
| `src/stores/` | Közös állapot: bejelentkezés (`auth.js`) és felület (`ui.js`) |
| `src/views/` | Oldalak: nyitóoldal, rendszerállapot, belépés, regisztráció, profil, információs oldalak |
| `src/components/` | Fejléc, mobil menü, lábléc, súgó |
| `src/style.css` | Közös stílusok, világos és sötét téma |

A fejlesztői szerver az `/api` kéréseket a `BACKEND_URL` címre továbbítja (alapértelmezés:
`http://127.0.0.1:8000`, lásd `.env.example`). A Rendszerállapot oldal (`/status`) a szervertől
kéri le az adatbázis tábláit, így a kliens és a szerver kapcsolata egy kattintással ellenőrizhető.
A felület a drótvázak szerint reszponzív: keskeny kijelzőn a menü a bal felső gombbal nyílik, a tartalom egy oszlopba rendeződik.

Új felirat felvételekor a kulcsot mindkét nyelvhez (`hu` és `en`) hozzá kell adni az `src/i18n.js` fájlban.
