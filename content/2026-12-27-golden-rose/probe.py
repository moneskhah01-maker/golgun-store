# samples the shade colours from the customer's swatch photos; writes hex.json and a check sheet
import json
from PIL import Image, ImageDraw
P={
 'cheek':('IMG_8822.JPG',14,{'101':(310,365),'102':(290,430),'103':(270,505),'104':(245,570),'105':(225,630),'106':(195,695),'107':(175,765),'108':(150,845),'109':(140,940)}),
 'contour':('IMG_8818.JPG',16,{'01':(770,330),'02':(650,400),'03':(490,480),'04':(230,400),'05':(130,500)}),
 'conc':('IMG_8816.JPG',9,{'01':(610,460),'02':(560,530),'03':(510,565),'04':(470,625),'05':(430,665),'06':(355,700),'07':(320,745),'08':(265,815),'09':(210,860),'10':(150,920)}),
 'mehrona':('IMG_8812.JPG',14,{'01':(290,350),'02':(290,800),'03':(740,350),'04':(740,800)}),
 'mood':('IMG_8787.JPG',16,{'101':(540,130),'102':(770,390),'103':(430,250),'104':(670,510),'105':(300,350),'106':(550,640),'107':(160,470),'108':(430,790)}),
 'lipoil':('IMG_8784.JPG',6,{'01':(460,488),'02':(435,535),'03':(410,575),'04':(380,612),'05':(350,650),'06':(325,688),'07':(300,722),'08':(272,762)}),
 'glow':('IMG_8778.JPG',9,{'01':(215,335),'02':(355,335),'03':(497,335),'04':(636,335),'05':(776,335),'06':(918,335)}),
}
out={}; T=620; sh=Image.new('RGB',(T*4,T*2),'white')
for n,(k,(f,r,pts)) in enumerate(P.items()):
    im=Image.open(f).convert('RGB'); d=im.copy(); dr=ImageDraw.Draw(d); out[k]={}
    for s,(x,y) in pts.items():
        px=sorted((im.getpixel((i,j)) for i in range(x-r,x+r) for j in range(y-r,y+r)),key=sum); px=px[:max(1,len(px)//5)] if k not in ("mehrona","glow","conc") else px[len(px)//4:3*len(px)//4]  # sheer swatches: the pigment-rich fifth
        out[k][s]='#%02X%02X%02X'%tuple(sum(p[c] for p in px)//len(px) for c in range(3))
        dr.rectangle([x-r,y-r,x+r,y+r],outline=(0,0,255),width=3); dr.text((x+r+3,y-8),s,fill=(0,0,255))
    d=d.resize((T,T)); sh.paste(d,((n%4)*T,(n//4)*T))
json.dump(out,open('../hex.json','w'),indent=1); print(json.dumps(out)); sh.resize((1800,900)).save('E:/VeeJay/Temp/probe.jpg',quality=85)
