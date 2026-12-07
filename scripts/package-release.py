import hashlib,json,pathlib,re,zipfile
root=pathlib.Path(__file__).resolve().parents[1]
files=[root/'fresh-core.php',root/'readme.txt',root/'README.md',*sorted((root/'includes').glob('*.php'))]
version=re.search(r'^\s*\* Version: (.+)$',(root/'fresh-core.php').read_text(),re.M).group(1).strip()
package=root/'download/fresh-core.zip'
expected={'WP-Fresh-Core/'+str(p.relative_to(root)):p for p in files}
# Keep the already published package byte-for-byte when the plugin source is unchanged.
# This lets a corrected distribution manifest retain the checksum of an uploaded ZIP.
reuse=False
try:
    with zipfile.ZipFile(package) as z:
        reuse=(z.testzip() is None and len(z.namelist())==len(expected)
               and set(z.namelist())==set(expected)
               and all(z.read(name)==p.read_bytes() for name,p in expected.items()))
except (OSError,zipfile.BadZipFile):
    pass
if not reuse:
    with zipfile.ZipFile(package,'w',zipfile.ZIP_DEFLATED) as z:
        for name,p in expected.items():z.write(p,name)
manifest=json.loads((root/'download/update.json').read_text())
manifest.update(version=version,sha256=hashlib.sha256(package.read_bytes()).hexdigest(),
                download_url='https://raw.githubusercontent.com/soufekladislav/WP-Fresh-Core/main/download/fresh-core.zip')
if not str(manifest.get('changelog','')).startswith(version+' '):
    manifest['changelog']=version+' – aktualizace Fresh Core.'
(root/'download/update.json').write_text(json.dumps(manifest,ensure_ascii=False,indent=2)+'\n')
# WordPress requires the manifest and ZIP on the same HTTPS host and directory.
public=root/'download/public/update.json'
public.parent.mkdir(parents=True,exist_ok=True)
public_data=dict(manifest,download_url='https://www.freshcrackers.cz/wp-content/uploads/fresh-crackers/fresh-core/fresh-core.zip')
public.write_text(json.dumps(public_data,ensure_ascii=False,indent=2)+'\n')
