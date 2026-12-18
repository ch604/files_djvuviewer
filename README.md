# DjVu viewer for Nextcloud

Open `.djvu` and `.djv` files right in Nextcloud. Click one in Files and it opens in the built-in viewer, the same way PDFs do. No download, no extra software.

The actual rendering is done by [DjVu.js](https://djvu.js.org), a DjVu reader that runs entirely in the browser. This app just plugs it into Nextcloud, the same way the official [PDF viewer app](https://github.com/nextcloud/files_pdfviewer) plugs in Mozilla's pdf.js.

> Works on **Nextcloud 35** and **Nextcloud 36**.

## Installing

1. Put this folder (or a symlink) into your Nextcloud `apps/` directory.
2. Build it:

   ```sh
   npm ci
   npm run build
   ```

3. Enable it, then let Nextcloud's frontend know about the new file type:

   ```sh
   occ app:enable files_djvuviewer
   occ maintenance:mimetype:update-js
   ```

That's it. DjVu files should now open in the viewer.

## How it works

When you open a DjVu file:

1. **Nextcloud asks "who can show this file?"** The app registers itself with the Nextcloud viewer as a handler for DjVu files. This part is tiny. The real viewer code only loads the first time you actually open a DjVu file.
2. **The viewer shows our component**, which is basically just an iframe.
3. **The iframe loads a small page from this app** (`templates/viewer.php`). It contains DjVu.js and a few lines of setup code (`src/frame.js`) that tell it which file to open.

### Nextcloud 35 vs 36

The two versions have different viewers, so the app has a small piece of code for each and picks the right one automatically:

- **Nextcloud 36** has the viewer built into the server. The app registers through the new viewer API (`src/main.js` and `src/views/DjVuView.vue`).
- **Nextcloud 35** uses the separate Viewer app. The DjVu app registers with that instead (`src/legacy.js`).

Everything after that, the iframe and DjVu.js, is the same on both.

On Nextcloud 35 the viewer only goes by file type, not file extension. So if DjVu files don't open there, make sure you ran `occ maintenance:mimetype:update-js` after enabling the app.

### Why an iframe?

DjVu.js needs some browser permissions Nextcloud normally doesn't allow. For example, it runs its decoder in a background worker created on the fly. Inside its own page, the app can grant those permissions to just that page, without weakening security for the rest of Nextcloud.

It also keeps things tidy. DjVu.js comes with its own interface and styles, so keeping it in a separate page stops it from clashing with Nextcloud's look.

### Where things live

| File | What it does |
| --- | --- |
| `src/main.js` | Nextcloud 36: registers the DjVu handler with the viewer |
| `src/views/DjVuView.vue` | Nextcloud 36: the viewer component. Shows the iframe and respects share download restrictions |
| `src/legacy.js` | Nextcloud 35: the same two things, for the older Viewer app |
| `src/utils/frameUrl.js` | Shared by both: builds the iframe address and listens for errors from it |
| `src/frame.js` | Runs inside the iframe; starts DjVu.js and opens the file |
| `templates/viewer.php` | The iframe page itself |
| `lib/Controller/DisplayController.php` | Serves that page, with the extra browser permissions DjVu.js needs |
| `lib/Listeners/` | Loads our script on Nextcloud pages and allows the iframe |
| `lib/Migration/` | Adds (and on uninstall, removes) the DjVu file type |
| `djvujs-get.mjs` | Downloads DjVu.js during the build |

## Development

```sh
npm ci
npm run watch     # rebuilds automatically as you edit
```

DjVu.js isn't on npm, so the build downloads it from its [GitHub releases](https://github.com/RussCoder/djvujs/releases) into `js/djvujs/`. To upgrade to a newer version, change `RELEASE` at the top of `djvujs-get.mjs`.

Other handy commands:

- `npm run lint`: check the code style
- `make appstore`: build a tarball for the Nextcloud app store (leaves out the source and build tooling)

## To Do

- [ ] Make DjVu.js's own **Save** and **Print** buttons use Nextcloud's download. Right now they're only hidden when a share disallows downloads.
- [ ] Follow Nextcloud's light/dark theme (DjVu.js is always dark for now)
- [ ] Show a proper icon and thumbnails for DjVu files in the file list
- [ ] Remember which page you were on
- [ ] Test on real Nextcloud 35 and 36 servers
- [ ] Support Nextcloud 34 and older? Probably just the version number in `appinfo/info.xml`, plus testing
- [ ] Translations, PHP linting and CI

## License

This app is licensed under **AGPL-3.0-or-later**.

It bundles DjVu.js, which comes in two parts: the decoding library (`djvu.js`)
is **GPL-2.0-or-later**, and the viewer interface (`djvu_viewer.js`) is
released under **The Unlicense** (public domain).
