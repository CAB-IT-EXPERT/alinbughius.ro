"""Re-encode existing, licensed fonts as WOFF2 without changing their glyphs.

Build dependency: fonttools[woff]. Original TTF files and OFL licenses are kept.
"""
from pathlib import Path
from fontTools.ttLib import TTFont

font_dir = Path(__file__).resolve().parent.parent / 'public/assets/fonts'
for name in ['dm-sans-400', 'dm-sans-600', 'dm-serif', 'dm-serif-italic']:
    source = font_dir / (name + '.ttf')
    target = font_dir / (name + '.woff2')
    with TTFont(source, recalcTimestamp=False) as original:
        original.flavor = 'woff2'
        original.save(target)
    with TTFont(source) as original, TTFont(target) as encoded:
        assert original.getBestCmap() == encoded.getBestCmap(), name
        assert original['hmtx'].metrics == encoded['hmtx'].metrics, name
        assert original['hhea'].ascent == encoded['hhea'].ascent, name
        assert original['hhea'].descent == encoded['hhea'].descent, name
    print(f'{name}: {source.stat().st_size} -> {target.stat().st_size} bytes')
