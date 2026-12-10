"""Builds the Gilbey Carpentry logo files (SVG) into public/images/brand/.

Run from the repo root after `npm install` (fonts come from @fontsource devDependencies):
    pip install fonttools brotli
    python3 tools/brand/build_logo.py
PNG, favicon and social images are made by tools/brand/build_raster.py.
"""
import math
import os
import sys

sys.path.insert(0, os.path.dirname(__file__))
import glyphs  # noqa: E402

OUT = os.path.join(os.path.dirname(__file__), '..', '..', 'public', 'images', 'brand')
FOREST, WALNUT, OAK, LINEN, BLACK, WHITE = '#26332c', '#795b42', '#c6ad83', '#f4efe5', '#1a1a1a', '#ffffff'
TAGLINE = 'BUILT WITH PRECISION AND INTEGRITY'

# Colour schemes: word, sub (CARPENTRY + tagline), frame, chisel handle, chisel metal
SCHEMES = {
    'color': (FOREST, WALNUT, WALNUT, WALNUT, FOREST),
    'reversed': (LINEN, OAK, OAK, OAK, LINEN),
    'black': (BLACK,) * 5,
    'white': (WHITE,) * 5,
}

# Chisel drawn pointing right, tip centre at (300, 17)
CHISEL = [
    ('handle', 'M10 0H138Q146 0 150 5Q153 9 156 9V25Q153 25 150 29Q146 34 138 34H10Q0 34 0 24V10Q0 0 10 0Z'),
    ('metal', 'M156 6H170V28H156Z'),
    ('metal', 'M170 9L184 11V23L170 25Z'),
    ('metal', 'M184 4H284L300 30H184Z'),
]


def chisel_transform(tipx, tipy, ang, scale):
    return f'translate({tipx:.2f} {tipy:.2f}) rotate({ang}) scale({scale}) translate(-300 -17)'


def chisel(tipx, tipy, ang, scale, handle, metal):
    t = chisel_transform(tipx, tipy, ang, scale)
    return f'<g transform="{t}">' + ''.join(
        f'<path d="{d}" fill="{handle if part == "handle" else metal}"/>' for part, d in CHISEL) + '</g>'


def knockout(mid, tipx, tipy, ang, scale, gap, w, h):
    """A mask that cuts a clear gap around the chisel out of whatever sits beneath it (transparent, any background)."""
    t = chisel_transform(tipx, tipy, ang, scale)
    halo = ''.join(f'<path d="{d}" fill="#000" stroke="#000" stroke-width="{gap * 2 / scale:.2f}" stroke-linejoin="round"/>' for _, d in CHISEL)
    return f'<mask id="{mid}" maskUnits="userSpaceOnUse" x="0" y="0" width="{w:.0f}" height="{h:.0f}"><rect width="{w:.0f}" height="{h:.0f}" fill="#fff"/><g transform="{t}">{halo}</g></mask>'


def svg(w, h, body, label, defs=''):
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w:.0f} {h:.0f}" width="{w:.0f}" height="{h:.0f}" role="img" aria-label="{label}">'
            f'<title>{label}</title>' + (f'<defs>{defs}</defs>' if defs else '') + body + '</svg>')


def logo(scheme='color', tag=True):
    word, sub, frame, handle, metal = SCHEMES[scheme]
    M, T, base = 70, 12, 290
    d, w, b, P = glyphs.text2('fraunces700', 'Gilbey', 180, M + 12, base)
    e, G = b[4], b[0]
    W = w + 2 * M + 24
    top = b[2][1] + 2  # top of the "l" ascender
    tipx, tipy, ang, csc = e[0] + 30, e[1] + 4, 33, 0.95

    # CARPENTRY runs from the G's left edge to just short of the y's tail
    tail_left = min(px for px, py in P[5] if py > base + 14)
    avail, tr, size = tail_left - 16 - G[0], 330, 50
    _, cw, _ = glyphs.text('franklin600', 'CARPENTRY', size, 0, 0, tr)
    size = size * avail / cw
    cap = size * 0.73
    cb = base + 18 + cap
    cd, _, _ = glyphs.text('franklin600', 'CARPENTRY', size, G[0] + 2, cb, tr)
    low = max(cb, max(py for px, py in P[5]))

    parts_text = f'<path d="{d}" fill="{word}"/><path d="{cd}" fill="{sub}"/>'
    if tag:
        tsize = 19.5
        _, tw, _ = glyphs.text('franklin500', TAGLINE, tsize, 0, 0, 160)
        tb = low + 42
        td, _, _ = glyphs.text('franklin500', TAGLINE, tsize, W / 2 - tw / 2, tb, 160)
        parts_text += f'<path d="{td}" fill="{sub}"/>'
        bot = tb - tsize * 0.36 - T / 2
        gapL, gapR = W / 2 - tw / 2 - 18, W / 2 + tw / 2 + 18
    else:
        bot, gapL = low + 26, None
    H = bot + T + 14
    x0, x1 = 10, W - 10

    # Frame: left top segment ends with a slant near the G; right top segment is cut parallel to the chisel
    gl = G[0] + (121.5 - 88.2) - 26
    sa, ca = math.sin(math.radians(ang)), math.cos(math.radians(ang))
    D = 13 * csc + 18
    cut = lambda yy: tipx + (D + (yy - tipy) * ca) / sa  # noqa: E731
    f = [f'M{x0} {top:.2f}H{gl + 6:.2f}L{gl - 6:.2f} {top + T:.2f}H{x0}Z',
         f'M{cut(top):.2f} {top:.2f}H{x1:.2f}V{top + T:.2f}H{cut(top + T):.2f}Z',
         f'M{x0} {top:.2f}H{x0 + T}V{bot + T:.2f}H{x0}Z',
         f'M{x1 - T:.2f} {top:.2f}H{x1:.2f}V{bot + T:.2f}H{x1 - T:.2f}Z']
    if gapL:
        f += [f'M{x0} {bot:.2f}H{gapL:.2f}V{bot + T:.2f}H{x0}Z', f'M{gapR:.2f} {bot:.2f}H{x1:.2f}V{bot + T:.2f}H{gapR:.2f}Z']
    else:
        f.append(f'M{x0} {bot:.2f}H{x1:.2f}V{bot + T:.2f}H{x0}Z')
    frame_paths = ''.join(f'<path d="{p}" fill="{frame}"/>' for p in f)

    # The chisel reaches above the frame; shift everything down so nothing is cropped
    ctop = tipy - (300 * csc) * sa - 20 * csc
    dy = max(0, 12 - ctop)
    defs = knockout('k', tipx, tipy, ang, csc, 7, W, H + dy)
    body = (f'<g transform="translate(0 {dy:.2f})"><g mask="url(#k)">{frame_paths}{parts_text}</g>'
            f'{chisel(tipx, tipy, ang, csc, handle, metal)}</g>')
    # mask coordinates are in the shifted group's space too
    body = body.replace('<g mask="url(#k)">', '<g mask="url(#k)">', 1)
    return svg(W, H + dy, body, 'Gilbey Carpentry', defs.replace('x="0" y="0"', f'x="0" y="{-dy:.2f}"'))


def mark(scheme='color', with_chisel=True, rounded=True):
    """Square G mark. scheme: color (forest tile), reversed (linen tile)."""
    tile, g, handle, metal = (FOREST, LINEN, OAK, LINEN) if scheme == 'color' else (LINEN, FOREST, WALNUT, FOREST)
    _, _, b = glyphs.text('fraunces700', 'G', 150, 0, 0)
    gb = b[0]
    gw, gh = gb[2] - gb[0], gb[3] - gb[1]
    oy = (136 if with_chisel else 120) + gh / 2 - gb[3]
    ox = 120 - gw / 2 - gb[0]
    d, _, _ = glyphs.text('fraunces700', 'G', 150, ox, oy)
    top = oy + gb[1]
    rx = 44 if rounded else 0
    body = f'<rect width="240" height="240" rx="{rx}" fill="{tile}"/>'
    defs = ''
    if with_chisel:
        defs = knockout('k', 132, top + 10, 33, 0.39, 5, 240, 240)
        body += f'<g mask="url(#k)"><path d="{d}" fill="{g}"/></g>' + chisel(132, top + 10, 33, 0.39, handle, metal)
    else:
        body += f'<path d="{d}" fill="{g}"/>'
    return svg(240, 240, body, 'Gilbey Carpentry', defs)


FILES = {
    'gilbey-logo.svg': lambda: logo('color', True),
    'gilbey-logo-wordmark.svg': lambda: logo('color', False),
    'gilbey-logo-reversed.svg': lambda: logo('reversed', True),
    'gilbey-logo-wordmark-reversed.svg': lambda: logo('reversed', False),
    'gilbey-logo-black.svg': lambda: logo('black', True),
    'gilbey-logo-wordmark-black.svg': lambda: logo('black', False),
    'gilbey-logo-white.svg': lambda: logo('white', True),
    'gilbey-logo-wordmark-white.svg': lambda: logo('white', False),
    'gilbey-mark.svg': lambda: mark('color'),
    'gilbey-mark-reversed.svg': lambda: mark('reversed'),
    'gilbey-mark-simple.svg': lambda: mark('color', with_chisel=False),
    'gilbey-mark-square.svg': lambda: mark('color', rounded=False),  # app icons: the device rounds the corners
}

if __name__ == '__main__':
    os.makedirs(OUT, exist_ok=True)
    for name, make in FILES.items():
        with open(os.path.join(OUT, name), 'w') as fh:
            fh.write(make())
        print(name)
