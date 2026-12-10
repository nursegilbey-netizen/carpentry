# Brand: logo files

All logo files live in `public/images/brand/` (in Git, and served at `/images/brand/…`).
The lettering is converted to outlines, so the files need no fonts installed. Typefaces: Fraunces 700 ("Gilbey") and Libre Franklin 500/600 ("CARPENTRY", tagline), both under the SIL Open Font License.

| File | Use |
|---|---|
| `gilbey-logo.svg` / `.png` | Main logo with tagline: estimates, print, signage |
| `gilbey-logo-wordmark.svg` / `.png` | Without tagline: website header, small spaces |
| `gilbey-logo-reversed.svg`, `gilbey-logo-wordmark-reversed.svg` | On dark backgrounds (forest green, photos): site footer |
| `gilbey-logo-black.svg`, `gilbey-logo-wordmark-black.svg` | One colour: engraving, stamps, fax/photocopy |
| `gilbey-logo-white.svg`, `gilbey-logo-wordmark-white.svg` | One colour white: shirts, truck lettering, vinyl |
| `gilbey-mark.svg` / `.png` | Square G mark: favicon, social profile picture, stickers |
| `gilbey-mark-reversed.svg` | G mark on linen |
| `gilbey-mark-simple.svg` | G without the chisel, for 16 px icons |
| `gilbey-mark-square.svg` | Square-cornered mark for app icons (devices round the corners) |
| `email-logo.png` | Top of the customer and owner emails (email apps don't show SVG) |
| `og-default.png` | Default image when a page is shared on Facebook, iMessage, LinkedIn |

Also generated into `public/`: `favicon.svg`, `favicon.ico` (16/32/48), `apple-touch-icon.png`, `icon-192.png`, `icon-512.png` (listed in `site.webmanifest`).

PNG logos are 2400 px wide with transparent backgrounds. The chisel's gap is cut out of the letters and frame (a mask), so every version works on any background colour.

## Colours

| | Hex |
|---|---|
| Forest (lettering) | `#26332c` |
| Walnut (frame, CARPENTRY, chisel handle) | `#795b42` |
| Oak (reversed frame and handle) | `#c6ad83` |
| Linen (background) | `#f4efe5` |

## Rebuilding

The files are generated, so change the drawing in `tools/brand/build_logo.py`, then:

```
npm install                      # brings the fonts (@fontsource devDependencies)
pip install fonttools brotli playwright pillow && playwright install chromium
python3 tools/brand/build_logo.py     # SVGs
python3 tools/brand/build_raster.py   # PNGs, favicons, share image
cp public/images/brand/gilbey-mark.svg public/favicon.svg
```
