"""Renders PNGs, favicons and the default social-share image from the SVGs in public/images/brand/.

Needs: pip install playwright pillow && playwright install chromium
Run after build_logo.py:  python3 tools/brand/build_raster.py
"""
import asyncio
import base64
import io
import os

from PIL import Image
from playwright.async_api import async_playwright

ROOT = os.path.join(os.path.dirname(__file__), '..', '..')
BRAND = os.path.join(ROOT, 'public', 'images', 'brand')
PUBLIC = os.path.join(ROOT, 'public')


def svg_size(path):
    import re
    head = open(path).read(400)
    m = re.search(r'viewBox="0 0 ([\d.]+) ([\d.]+)"', head)
    return float(m.group(1)), float(m.group(2))


async def render(page, svg_path, width, height=None, background=None, pad=0):
    w, h = svg_size(svg_path)
    height = height or round(width * h / w)
    bg = background or 'transparent'
    inner_w, inner_h = width - 2 * pad, height - 2 * pad
    html = (f'<html><body style="margin:0;background:{bg}"><div style="width:{width}px;height:{height}px;display:flex;'
            f'align-items:center;justify-content:center"><img src="data:image/svg+xml;base64,{base64.b64encode(open(svg_path, "rb").read()).decode()}" '
            f'style="width:{inner_w}px;height:{inner_h}px;object-fit:contain"></div></body></html>')
    await page.set_viewport_size({'width': width, 'height': height})
    await page.set_content(html)
    await page.wait_for_load_state('networkidle')
    return await page.screenshot(omit_background=background is None, clip={'x': 0, 'y': 0, 'width': width, 'height': height})


async def main():
    async with async_playwright() as p:
        browser = await p.chromium.launch()
        page = await browser.new_page()
        out = lambda name, data: open(os.path.join(BRAND, name), 'wb').write(data)  # noqa: E731

        # Logos as transparent PNGs, 2400 px wide (for documents, print shops and anywhere SVG isn't accepted)
        for name in sorted(os.listdir(BRAND)):
            if name.startswith('gilbey-logo') and name.endswith('.svg'):
                out(name.replace('.svg', '.png'), await render(page, os.path.join(BRAND, name), 2400))
        # Logo for emails (email apps don't show SVG): 600 px wide, on linen so it reads in dark-mode mail too
        out('email-logo.png', await render(page, os.path.join(BRAND, 'gilbey-logo-wordmark.svg'), 600, background='#f4efe5', pad=10))
        # Marks
        for name in ('gilbey-mark.svg', 'gilbey-mark-reversed.svg', 'gilbey-mark-simple.svg'):
            out(name.replace('.svg', '.png'), await render(page, os.path.join(BRAND, name), 1024))
        # App and home-screen icons: square, the device rounds them
        sq = os.path.join(BRAND, 'gilbey-mark-square.svg')
        for size, name in ((180, 'apple-touch-icon.png'), (192, 'icon-192.png'), (512, 'icon-512.png')):
            open(os.path.join(PUBLIC, name), 'wb').write(await render(page, sq, size))
        # favicon.ico: plain G at 16 px (the chisel is lost that small), G with chisel at 32 and 48
        imgs = []
        for size, src in ((16, 'gilbey-mark-simple.svg'), (32, 'gilbey-mark.svg'), (48, 'gilbey-mark.svg')):
            imgs.append(Image.open(io.BytesIO(await render(page, os.path.join(BRAND, src), size))).convert('RGBA'))
        imgs[2].save(os.path.join(PUBLIC, 'favicon.ico'), sizes=[(16, 16), (32, 32), (48, 48)], append_images=imgs[:2])
        # Default social-share image (Facebook, iMessage, LinkedIn previews): 1200x630 on linen
        out('og-default.png', await render(page, os.path.join(BRAND, 'gilbey-logo.svg'), 1200, 630, background='#f4efe5', pad=120))
        await browser.close()


if __name__ == '__main__':
    asyncio.run(main())
    print('done')
