# python check.py <base url> : checks every product page against products.json, then adds one of every shade to a bag (session only, no order).
import json,re,sys,html,urllib.request,urllib.parse,http.cookiejar,os
from concurrent.futures import ThreadPoolExecutor
B=sys.argv[1].rstrip('/'); W=int(sys.argv[2]) if len(sys.argv)>2 else 4
D=json.load(open(os.path.join(os.path.dirname(os.path.abspath(__file__)),'products.json'),encoding='utf-8'))
FA=str.maketrans('۰۱۲۳۴۵۶۷۸۹','0123456789'); num=lambda s:int(re.sub(r'\D','',s.translate(FA)) or 0)
def op(): return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def get(o,u,d=None): return o.open(urllib.request.Request(u,data=urllib.parse.urlencode(d).encode() if d else None,headers={'User-Agent':'Mozilla/5.0'}),timeout=60).read().decode('utf-8')
def one(p):
    bad=[]; o=op(); u=f"{B}/product/{p['slug']}/"; h=get(o,u)
    def ok(c,m):
        if not c: bad.append(m)
    ok(not re.search(r'Fatal error|Warning:|Notice:|Deprecated:|critical error',h),'php error')
    ok(html.unescape(re.search(r'<title>(.*?)</title>',h,re.S).group(1))==p['seo_title'],'title')
    ok(num(re.search(r'<span class="price">(.*?)</span>',h,re.S).group(1))==int(p['price']),'price')
    ok(re.sub('<[^>]+>','',html.unescape(re.search(r'<h1[^>]*>(.*?)</h1>',h,re.S).group(1))).split()==p['name'].split(),'h1')
    sh=re.findall(r'name="attribute_pa_shade" value="([^"]+)" data-vid="(\d+)"[^>]*?(disabled)?[^>]*>',h)
    ok([s[0] for s in sh]==[s['slug'] for s in p['shades']],'shade order '+str([s[0] for s in sh]))
    ok(h.count('--c:#')==2*len(p['shades']),'dots'); ok(h.count('<details class="qa"')==len(p['faq']),'faq'); ok(len(re.findall(r'<dt>',h))==len(p['specs']),'specs')
    ok(h.count('class="g-th"')==(len(p['images']) if len(p['images'])>1 else 0),'gallery '+str(h.count('class="g-th"')))
    ld=[json.loads(x) for x in re.findall(r'<script type="application/ld\+json">(.*?)</script>',h,re.S)]; pr=[x for x in ld if x['@type']=='Product'][0]
    of=pr['offers']; ok(float(of.get('lowPrice',of.get('price')))==int(p['price'])*10,'ld price'); ok(pr.get('brand',{}).get('name','')==p['brand'],'ld brand'); ok(of['availability'].endswith('InStock'),'ld stock'); ok(len(pr['image'])==len(p['images']),'ld images')
    imgs=set(re.findall(r'data-full="([^"]+)"',h)); 
    for i in imgs:
        try: ok(urllib.request.urlopen(urllib.request.Request(i,headers={'User-Agent':'Mozilla/5.0'}),timeout=60).status==200,'img')
        except Exception as e: bad.append('img '+i[-50:])
    pid=re.search(r'name="add-to-cart" value="(\d+)"',h).group(1); n=0
    for s in (sh or [None]):
        d={'quantity':1,'add-to-cart':pid}
        if s: d.update({'attribute_pa_shade':s[0],'variation_id':s[1],'product_id':pid})
        get(o,u,d); n+=1
    c=get(o,B+'/cart/'); ok(c.count('<div class="line">')==n,'bag lines %d/%d'%(c.count('<div class="line">'),n))
    ok(num(re.search(r'جمع کل</span><span>(.*?)</div>',c,re.S).group(1).split('&nbsp;')[0])==n*int(p['price']),'bag sum')
    return p['slug'],n,bad
with ThreadPoolExecutor(W) as ex: R=list(ex.map(one,D))
for r in R: print('OK ' if not r[2] else 'BAD',r[0],'bag',r[1],r[2] or '')
print('ALL OK' if not any(r[2] for r in R) else 'PROBLEMS')
