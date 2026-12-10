"""Turns lettering from the open-licensed fonts (OFL) into SVG outlines for the logo."""
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.pens.boundsPen import BoundsPen
import os
F=os.path.join(os.path.dirname(__file__),'..','..','node_modules','@fontsource')+'/'
FONTS={'fraunces700':F+'fraunces/files/fraunces-latin-700-normal.woff2','fraunces600':F+'fraunces/files/fraunces-latin-600-normal.woff2',
'franklin600':F+'libre-franklin/files/libre-franklin-latin-600-normal.woff2','franklin500':F+'libre-franklin/files/libre-franklin-latin-500-normal.woff2'}
_c={}
def font(k):
    if k not in _c: _c[k]=TTFont(FONTS[k])
    return _c[k]
def text(k,s,size,x=0,y=0,track=0,kern=True):
    """returns (d, width, boxes[]) ; y is baseline; track in em/1000"""
    f=font(k); gs=f.getGlyphSet(); cmap=f.getBestCmap(); upm=f['head'].unitsPerEm; sc=size/upm
    pen=SVGPathPen(gs); cx=0; boxes=[]
    names=[cmap[ord(ch)] for ch in s]
    for i,n in enumerate(names):
        tp=TransformPen(pen,(sc,0,0,-sc,x+cx*sc,y))
        gs[n].draw(tp)
        bp=BoundsPen(gs); gs[n].draw(bp); b=bp.bounds or (0,0,0,0)
        boxes.append((x+(cx+b[0])*sc, y-b[3]*sc, x+(cx+b[2])*sc, y-b[1]*sc))
        cx+=gs[n].width+track
    w=(cx-track)*sc
    return pen.getCommands(), w, boxes

from fontTools.pens.basePen import BasePen
from fontTools.pens.recordingPen import RecordingPen
class MapPen:
    """wraps a pen, mapping every point through fn (glyph units)"""
    def __init__(s,pen,fn): s.p=pen; s.f=fn
    def moveTo(s,pt): s.p.moveTo(s.f(pt))
    def lineTo(s,pt): s.p.lineTo(s.f(pt))
    def curveTo(s,*pts): s.p.curveTo(*[s.f(p) for p in pts])
    def qCurveTo(s,*pts): s.p.qCurveTo(*[None if p is None else s.f(p) for p in pts])
    def closePath(s): s.p.closePath()
    def endPath(s): s.p.endPath()
    def addComponent(s,g,t): s.p.addComponent(g,t)
def text2(k,s,size,x=0,y=0,track=0,maps=None):
    """like text(), with maps={index: fn(pt)->pt} applied in font units; returns d,width,boxes,points-per-index"""
    f=font(k); gs=f.getGlyphSet(); cmap=f.getBestCmap(); upm=f['head'].unitsPerEm; sc=size/upm
    pen=SVGPathPen(gs); cx=0; boxes=[]; pts={}
    for i,ch in enumerate(s):
        n=cmap[ord(ch)]; fn=(maps or {}).get(i,lambda p:p)
        tp=TransformPen(pen,(sc,0,0,-sc,x+cx*sc,y))
        gs[n].draw(MapPen(tp,fn))
        rec=RecordingPen(); gs[n].draw(MapPen(rec,fn))
        P=[(x+(cx+px)*sc, y-py*sc) for op,args in rec.value for (px,py) in [a for a in args if a is not None]]
        pts[i]=P
        xs=[p[0] for p in P]; ys=[p[1] for p in P]
        boxes.append((min(xs),min(ys),max(xs),max(ys)))
        cx+=gs[n].width+track
    return pen.getCommands(),(cx-track)*sc,boxes,pts
