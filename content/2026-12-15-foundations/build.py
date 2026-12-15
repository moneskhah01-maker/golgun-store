# Builds products.json (what goes on the site) from copy.json (the copywriter's text) and the shop facts.
# Run: python build.py   (from this folder)
import json, re, html

copy = json.load(open('copy.json', encoding='utf-8'))

FA = str.maketrans('0123456789', '۰۱۲۳۴۵۶۷۸۹')


def body(p, care_title='نکات نگهداری'):
    li = lambda xs: ''.join('<li>%s</li>' % html.escape(x, quote=False) for x in xs)
    return (p['intro']
            + '<h3>ویژگی‌ها</h3><ul>%s</ul>' % li(p['features'])
            + '<h3>روش استفاده</h3><ol>%s</ol>' % li(p['how_to'])
            + '<h3>%s</h3><ul>%s</ul>' % (care_title, li(p['care'])))


def split_shade(text):
    # "۱۰۱ بژ (Beige): بژ روشن ..." -> ("بژ (Beige)", "بژ روشن ...");  "عاجی ...؛ مناسب ..." -> ("", text)
    if ':' in text:
        head, note = text.split(':', 1)
        name = re.sub(r'^[۰-۹0-9]+\s*', '', head).strip()
        return name, note.strip()
    return '', text.strip()


# swatch colours sampled from the customer's swatch photos (2.jpg, 5.jpg)
HEX = {
    'golden-rose-cc': {'101': '#F0C69C', '102': '#F6CCA8', '103': '#F6C7A4', '104': '#F4AF80', '105': '#EBA770'},
    'gabrini-derma': {'101': '#EFD6C4', '102': '#EDC6AD', '103': '#E0AB82', '104': '#C58760'},
}
PRICE = {'golden-rose-cc': '1900000', 'gabrini-derma': '750000'}   # toman, owner 2026-12-15
BRAND = {'golden-rose-cc': 'گلدن رز', 'gabrini-derma': 'گابرینی'}
# images: customer files -> served names (order: main first, then gallery)
IMAGES = {
    'golden-rose-cc': [('1.jpg', 'main'), ('2.jpg', 'swatch')],
    'gabrini-derma': [('3.jpg', 'main'), ('5.jpg', 'swatch'), ('6.jpg', 'hand'), ('4.jpg', 'back')],
}
GTIN = {('gabrini-derma', '101'): '8696814078513'}   # printed on the back of the 101 tube

out = []
for key, p in copy.items():
    alts = dict(p['image_alts'])
    if key == 'gabrini-derma':
        alts['hand'] = 'تیوب کرم پودر درما میکاپ کاور گابرینی در دست و تست رنگ روی پشت دست'
    specs = [r for r in p['specs'] if not r[1].startswith('دارای SPF15 (')]
    specs.insert(0, ['برند', p['brand']])
    shades = []
    for slug, text in p['shade_guide'].items():
        name, note = split_shade(text)
        shades.append({'slug': slug, 'hex': HEX[key][slug], 'name': name, 'note': note})
    out.append({
        'key': key,
        'name': p['name'], 'slug': p['slug'], 'brand': BRAND[key], 'size': p['size'],
        'short': p['short'], 'description': body(p),
        'seo_title': p['seo_title'], 'seo_desc': p['short'],
        'tags': p['tags'], 'price': PRICE[key],
        'shades': shades, 'shade_tip': p['shade_tip'], 'specs': specs, 'faq': p['faq'],
        'images': [{'src': f, 'file': p['image_files'][role], 'alt': alts[role]} for f, role in IMAGES[key]],
        'gtin': {s: g for (k, s), g in GTIN.items() if k == key},
    })

json.dump(out, open('products.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print('products.json:', [(o['slug'], len(o['shades']), len(o['images'])) for o in out])
