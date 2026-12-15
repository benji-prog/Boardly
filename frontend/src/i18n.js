// Kétnyelvű (magyar / angol) felület. A kiválasztott nyelv a böngészőben marad.
import { reactive } from 'vue'

const messages = {
  hu: {
    // Közös elemek: menüsáv, kezdőlap, rendszerállapot
    'common.close': 'Bezárás',
    'common.loading': 'Betöltés…',
    'header.home': 'Boardly kezdőlap',
    'header.menu': 'Menü',
    'header.language': 'Nyelv',
    'nav.home': 'Kezdőlap',
    'home.slogan': 'A csapat összes feladata egy táblán.',
    'home.intro': 'A Boardly egyszerű projekt- és feladatkezelő kisebb csapatoknak és diákcsoportoknak. Tervezzétek meg a munkát, osszátok ki, és kövessétek a haladást táblázatok és hosszú üzenetváltások nélkül.',
    'home.aboutTitle': 'Egyszerű eszköz a közös munkához',
    'home.about': 'Minden projekt saját táblát kap. A kártyák a Teendő oszlopból a Folyamatban oszlopon át a Kész oszlopba kerülnek, és asztali gépen, táblagépen és telefonon is mindenki ugyanazt látja.',
    'home.f1.title': 'Kanban-táblák',
    'home.f1.text': 'Oszlop minden munkafázishoz, a kártyák húzással mozgathatók.',
    'home.f2.title': 'Szerepkörök és megosztás',
    'home.f2.text': 'Csapattagok meghívása felhasználónév alapján tulajdonosként, menedzserként vagy tagként.',
    'home.f3.title': 'Címkék és határidők',
    'home.f3.text': 'Prioritás, határidő és színes címkék minden kártyán.',
    'home.f4.title': 'Hozzászólások és értesítések',
    'home.f4.text': 'A feladatok megbeszélése helyben, értesítés a változásokról.',
    'footer.text': 'Boardly – projekt- és feladatkezelés kisebb csapatoknak és diákcsoportoknak.',
    'footer.rights': 'Minden jog fenntartva.',
    'footer.privacy': 'Adatvédelmi tájékoztató',
    'footer.terms': 'Felhasználási feltételek',
    'info.privacy.title': 'Adatvédelmi tájékoztató',
    'info.privacy.text': 'Az adatvédelmi tájékoztató a Boardly élesítése előtt jelenik meg.',
    'info.terms.title': 'Felhasználási feltételek',
    'info.terms.text': 'A felhasználási feltételek a Boardly élesítése előtt jelennek meg.',
    'info.notFound.title': 'Az oldal nem található',
    'info.notFound.text': 'A keresett oldal nem létezik.',
    'info.back': 'Vissza a kezdőlapra',
    'help.title': 'Gyors súgó',
    'help.open': 'Súgó',
    'error.generic': 'Hiba történt. Kérjük, próbáld újra.',
    'help.language': 'A jobb felső sarokban válthatsz magyar és angol nyelv között.',
    // Fiókok: bejelentkezés, regisztráció, profil
    'common.save': 'Mentés',
    'header.signIn': 'Bejelentkezés',
    'header.profile': 'Profil',
    'header.theme': 'Téma',
    'header.signOut': 'Kijelentkezés',
    'header.register': 'Regisztráció',
    'theme.light': 'világos',
    'theme.dark': 'sötét',
    'theme.system': 'rendszer',
    'home.start': 'Kezdjük el',
    'home.open': 'Projektjeim megnyitása',
    'auth.loginTitle': 'Bejelentkezés',
    'auth.loginSubtitle': 'Üdv újra a Boardlyban!',
    'auth.registerTitle': 'Fiók létrehozása',
    'auth.registerSubtitle': 'Kevesebb mint egy perc.',
    'auth.email': 'E-mail-cím',
    'auth.password': 'Jelszó',
    'auth.password2': 'Jelszó újra',
    'auth.fullName': 'Teljes név',
    'auth.username': 'Felhasználónév',
    'auth.usernameHint': '3–30 karakter: betűk, számok és alulvonás. A csapattagok ezzel találnak meg.',
    'auth.loginBtn': 'Belépés',
    'auth.registerBtn': 'Fiók létrehozása',
    'auth.noAccount': 'Még nincs fiókod?',
    'auth.createOne': 'Regisztráció',
    'auth.hasAccount': 'Már van fiókod?',
    'header.profile.link': 'Profil',
    'profile.title': 'Profil',
    'profile.account': 'Fiókadatok',
    'profile.saved': 'A módosítások mentve.',
    'profile.appearance': 'Megjelenés',
    'profile.language': 'Nyelv',
    'profile.password': 'Jelszó módosítása',
    'profile.currentPassword': 'Jelenlegi jelszó',
    'profile.newPassword': 'Új jelszó',
    'profile.newPassword2': 'Új jelszó újra',
    'profile.passwordChanged': 'A jelszó megváltozott. A többi eszközön újra be kell jelentkezni.',
    'profile.changePassword': 'Jelszó módosítása',
    'lang.hu': 'Magyar',
    'lang.en': 'English',
    'help.account': 'A profiloldalon módosíthatod a neved, a témát, a nyelvet és a jelszavad.',
  },
  en: {
    // Közös elemek: menüsáv, kezdőlap, rendszerállapot
    'common.close': 'Close',
    'common.loading': 'Loading…',
    'header.home': 'Boardly home',
    'header.menu': 'Menu',
    'header.language': 'Language',
    'nav.home': 'Home',
    'home.slogan': "All of your team's tasks on one board.",
    'home.intro': 'Boardly is a simple project and task manager for small teams and school groups. Plan the work, share it out and follow progress without spreadsheets or long chat threads.',
    'home.aboutTitle': 'Built for teams that want to keep it simple',
    'home.about': 'Every project gets its own board. Cards move from To do through In progress to Done, and everyone on the team sees the same picture on desktop, tablet and phone.',
    'home.f1.title': 'Kanban boards',
    'home.f1.text': 'Columns for every stage, cards you can drag between them.',
    'home.f2.title': 'Roles and sharing',
    'home.f2.text': 'Invite teammates by username as owner, manager or member.',
    'home.f3.title': 'Labels and deadlines',
    'home.f3.text': 'Priorities, due dates and coloured labels on every card.',
    'home.f4.title': 'Comments and notifications',
    'home.f4.text': 'Discuss tasks in place and see what changed.',
    'footer.text': 'Boardly – project and task management for small teams and school groups.',
    'footer.rights': 'All rights reserved.',
    'footer.privacy': 'Privacy Policy',
    'footer.terms': 'Terms of Service',
    'info.privacy.title': 'Privacy Policy',
    'info.privacy.text': 'The privacy policy will be published before Boardly goes live.',
    'info.terms.title': 'Terms of Service',
    'info.terms.text': 'The terms of service will be published before Boardly goes live.',
    'info.notFound.title': 'Page not found',
    'info.notFound.text': 'The page you were looking for does not exist.',
    'info.back': 'Back to home',
    'help.title': 'Quick help',
    'help.open': 'Help',
    'error.generic': 'Something went wrong. Please try again.',
    'help.language': 'Switch between Hungarian and English in the top right corner.',
    // Fiókok: bejelentkezés, regisztráció, profil
    'common.save': 'Save',
    'header.signIn': 'Sign in',
    'header.profile': 'Profile',
    'header.theme': 'Theme',
    'header.signOut': 'Sign out',
    'header.register': 'Create an account',
    'theme.light': 'light',
    'theme.dark': 'dark',
    'theme.system': 'system',
    'home.start': 'Get started',
    'home.open': 'Open my projects',
    'auth.loginTitle': 'Sign in',
    'auth.loginSubtitle': 'Welcome back to Boardly.',
    'auth.registerTitle': 'Create your account',
    'auth.registerSubtitle': 'It takes less than a minute.',
    'auth.email': 'Email',
    'auth.password': 'Password',
    'auth.password2': 'Confirm password',
    'auth.fullName': 'Full name',
    'auth.username': 'Username',
    'auth.usernameHint': '3–30 characters: letters, numbers and underscores. Teammates find you by this.',
    'auth.loginBtn': 'Sign in',
    'auth.registerBtn': 'Create account',
    'auth.noAccount': 'No account yet?',
    'auth.createOne': 'Create one',
    'auth.hasAccount': 'Already registered?',
    'header.profile.link': 'Profile',
    'profile.title': 'Profile',
    'profile.account': 'Account details',
    'profile.saved': 'Changes saved.',
    'profile.appearance': 'Appearance',
    'profile.language': 'Language',
    'profile.password': 'Change password',
    'profile.currentPassword': 'Current password',
    'profile.newPassword': 'New password',
    'profile.newPassword2': 'Confirm new password',
    'profile.passwordChanged': 'Your password has been changed. Other devices have been signed out.',
    'profile.changePassword': 'Change password',
    'lang.hu': 'Magyar',
    'lang.en': 'English',
    'help.account': 'On the profile page you can change your name, theme, language and password.',
  },
}

export const LOCALES = ['hu', 'en']

function initialLocale() {
  try {
    const saved = localStorage.getItem('boardly.locale')
    if (LOCALES.includes(saved)) return saved
  } catch { /* privát mód */ }
  return navigator.language?.startsWith('hu') ? 'hu' : 'en'
}

export const i18n = reactive({ locale: initialLocale() })
document.documentElement.lang = i18n.locale

export function setLocale(locale) {
  i18n.locale = locale
  document.documentElement.lang = locale
  try { localStorage.setItem('boardly.locale', locale) } catch { /* privát mód */ }
}

/** Fordítás kulcs alapján; a {név} jellegű helyeket a params tölti ki. */
export function t(key, params = {}) {
  const text = messages[i18n.locale][key] ?? messages.en[key] ?? key
  return text.replace(/\{(\w+)\}/g, (_, k) => params[k] ?? '')
}

/** Az alapértelmezett oszlopnevek fordítása; az egyéni nevek változatlanok maradnak. */
export function columnName(name) {
  return messages[i18n.locale][`col.${name}`] ?? name
}

/** Dátumok és időpontok formázása a kiválasztott nyelv szerint. */
export const dateLocale = () => (i18n.locale === 'hu' ? 'hu-HU' : 'en-GB')
export const formatDate = (value, opts) => new Date(value).toLocaleDateString(dateLocale(), opts)
export const formatDateTime = (value) => new Date(value).toLocaleString(dateLocale())
