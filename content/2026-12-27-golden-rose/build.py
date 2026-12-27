# Builds products.json (what goes on the site) and images/ from copy1.py, copy2.py, hex.json and source/.
import html, json, os, re
import numpy as np
from PIL import Image, ImageDraw, ImageFilter, ImageFont
from copy1 import CARE, P1
from copy2 import P2
HEX = json.load(open('hex.json')); HEX['palette'] = {'01': '#B8693C', '02': '#555B6B'}
os.makedirs('images', exist_ok=True)
FULL = {'brow', 'sharp', 'cheek', 'conc', 'mehrona', 'powder', 'spray', 'mascara', 'palette', 'mood', 'belt', 'glow'}  # main photo stands free on its background

def pad(im):
    """The product, whole, on a 1400x1000 cream canvas: the gallery (7:5) and the cards (4:5) then cut nothing off."""
    a = np.asarray(im.convert('RGB')).astype(int); h, w, _ = a.shape
    bg = np.median(np.concatenate([a[:20].reshape(-1, 3), a[-20:].reshape(-1, 3)]), axis=0)
    m = (np.abs(a - bg).sum(2) > 90); ys, xs = np.where(m); x0, x1, y0, y1 = xs.min(), xs.max(), ys.min(), ys.max()
    s = min(730 / (x1 - x0), 900 / (y1 - y0), 1.0)
    im = im.convert('RGB').resize((round(w * s), round(h * s)), Image.LANCZOS); a = np.asarray(im)
    cx, cy = round((x0 + x1) / 2 * s), round((y0 + y1) / 2 * s); L, T = 700 - cx, 500 - cy
    p = [(max(T, 0), max(1000 - T - a.shape[0], 0)), (max(L, 0), max(1400 - L - a.shape[1], 0)), (0, 0)]
    big = np.pad(a, p, mode='edge'); oy, ox = max(-T, 0), max(-L, 0); big = Image.fromarray(big[oy:oy + 1000, ox:ox + 1400])
    mask = Image.new('L', (1400, 1000), 255); d = ImageDraw.Draw(mask); e = 14
    d.rectangle([max(L, 0) + (e if L > 0 else 0), max(T, 0) + (e if T > 0 else 0), min(L + a.shape[1], 1400) - e, min(T + a.shape[0], 1000) - (e if T + a.shape[0] < 1000 else 0)], fill=0)
    # the added border comes from the background alone, so no product colour glows into it
    b = np.asarray(big).astype(int); hit = Image.fromarray(((np.abs(b - bg).sum(2) > 24) * 255).astype('uint8')).filter(ImageFilter.MaxFilter(31))
    clean = Image.composite(Image.new('RGB', big.size, tuple(int(v) for v in bg)), big, hit).filter(ImageFilter.GaussianBlur(40))
    return Image.composite(clean, big, mask.filter(ImageFilter.GaussianBlur(9)))

out, warn = [], []
esc = lambda x: html.escape(x, quote=False)
li = lambda xs: ''.join('<li>%s</li>' % esc(x) for x in xs)
for p in P1 + P2:
    k = p['key']
    for i, (src, name, alt) in enumerate(p['images']):
        im = Image.open('source/%s.JPG' % src).convert('RGB')
        if src == 'IMG_8784':  # the photo prints "02" twice; the first swatch is 01
            a = np.asarray(im).astype(int); lit = a[519:540, 503:536].reshape(-1, 3); c = tuple(int(v) for v in np.median(lit[lit.sum(1) < 720], axis=0))
            d = ImageDraw.Draw(im); d.rounded_rectangle([494, 516, 543, 543], 11, fill=c)
            d.text((518, 529), '01', font=ImageFont.truetype('C:/Windows/Fonts/arialbd.ttf', 19), fill='white', anchor='mm')
        if src == 'IMG_8817': im = im.crop((330, 110, 930, 570))  # below this the photo prints another name and an SPF this stick does not have
        if src == 'IMG_8796':  # the photo prints "02"; Warm Nude is 01
            t = Image.new('L', (160, 160), 0); ImageDraw.Draw(t).rectangle([34, 52, 126, 112], fill=255)
            im.paste(im.getpixel((512, 103)), (524 - 80, 73 - 80), t.rotate(-37, Image.BICUBIC).filter(ImageFilter.GaussianBlur(2)))
            t = Image.new('L', (160, 160), 0); ImageDraw.Draw(t).text((80, 80), '01', font=ImageFont.truetype('C:/Windows/Fonts/ariblk.ttf', 45), fill=255, anchor='mm')
            im.paste((134, 64, 54), (524 - 80, 73 - 80), t.rotate(-37, Image.BICUBIC))
        if i == 0 and k in FULL: im = pad(im)
        im.save('images/' + name, 'JPEG', quality=88, optimize=True, progressive=True)
    body = ''.join('<p>%s</p>' % esc(x) for x in p['intro']) + '<h3>ویژگی‌ها</h3><ul>%s</ul><h3>روش استفاده</h3><ol>%s</ol><h3>نکات نگهداری و ایمنی</h3><ul>%s</ul>' % (li(p['features']), li(p['how']), li(p.get('care', CARE)))
    sh = [{'slug': s, 'hex': HEX[k][s], 'name': n, 'note': t} for s, n, t in p.get('shades', [])]
    if sh and set(HEX[k]) != {s['slug'] for s in sh}: warn.append((k, 'shade/hex mismatch'))
    if not 95 <= len(p['short']) <= 160: warn.append((k, 'short', len(p['short'])))
    if len(p['seo']) > 60: warn.append((k, 'seo', len(p['seo'])))
    txt = json.dumps(p, ensure_ascii=False)
    for bad in ('SPF 15', ' می ', 'ي', 'ك', '  '):
        if bad in txt: warn.append((k, 'text', bad))
    if re.search(r'\|', json.dumps(p.get('specs')) + json.dumps(p['faq']) + json.dumps(p.get('shades', []))): warn.append((k, 'pipe'))
    out.append(dict(key=k, name=p['name'], slug=p['slug'], cat=p['cat'], brand=p['brand'], size=p['size'], price=str(p['price']), short=p['short'], description=body, seo_title=p['seo'], seo_desc=p['short'],
                    tags=p['tags'], shades=sh, shade_tip=p.get('tip', ''), specs=p['specs'], faq=p['faq'], images=[{'src': s, 'file': f, 'alt': a} for s, f, a in p['images']]))
json.dump(out, open('products.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(out), 'products', sum(len(o['images']) for o in out), 'images', sum(len(o['shades']) for o in out), 'shades'); print('warnings:', warn)
print('slugs unique', len({o['slug'] for o in out}) == 14, 'files unique', len({i['file'] for o in out for i in o['images']}) == sum(len(o['images']) for o in out))
