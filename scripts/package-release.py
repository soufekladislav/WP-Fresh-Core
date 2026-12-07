import hashlib,json,pathlib,re,zipfile
root=pathlib.Path(__file__).resolve().parents[1]
files=[root/'fresh-core.php',root/'readme.txt',root/'README.md',*sorted((root/'includes').glob('*.php'))]
version=re.search(r'^\s*\* Version: (.+)$',(root/'fresh-core.php').read_text(),re.M).group(1).strip()
package=root/'download/fresh-core.zip'
with zipfile.ZipFile(package,'w',zipfile.ZIP_DEFLATED) as z:
    for p in files:z.write(p,'WP-Fresh-Core/'+str(p.relative_to(root)))
manifest=json.loads((root/'download/update.json').read_text())
manifest.update(version=version,sha256=hashlib.sha256(package.read_bytes()).hexdigest())
(root/'download/update.json').write_text(json.dumps(manifest,ensure_ascii=False,indent=2)+'\n')
