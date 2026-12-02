from pathlib import Path
import zipfile
root = Path(__file__).resolve().parents[1]
output = root / 'dist' / 'otter-synca.zip'
output.parent.mkdir(exist_ok=True)
files = [root / name for name in ['otter-synca.php', 'uninstall.php', 'readme.txt', 'LICENCE.txt']]
for directory in ['admin', 'includes', 'languages', 'public']:
    files.extend(path for path in (root / directory).rglob('*') if path.is_file())
with zipfile.ZipFile(output, 'w', zipfile.ZIP_DEFLATED) as archive:
    for path in sorted(files):
        if path.is_symlink():
            raise RuntimeError('Symbolic links are not allowed in the release package.')
        if any(part.startswith('.') for part in path.relative_to(root).parts):
            continue
        info = zipfile.ZipInfo((Path('otter-synca') / path.relative_to(root)).as_posix(), (1980, 1, 1, 0, 0, 0))
        info.compress_type = zipfile.ZIP_DEFLATED
        info.external_attr = 0o100644 << 16
        archive.writestr(info, path.read_bytes())
print(str(output))
