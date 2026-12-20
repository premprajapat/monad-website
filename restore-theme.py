"""Restore the bundled Sublime+ theme from a clean checkout."""
from pathlib import Path
from hashlib import sha256
from io import BytesIO
from zipfile import ZipFile

root = Path(__file__).resolve().parent
packages = root / 'packages'
dest = root / 'web/themes/contrib'
if (dest / 'sublimeplus').exists():
    raise SystemExit('Sublime+ already exists. Leaving it unchanged.')
data = b''.join(p.read_bytes() for p in sorted(packages.glob('sublimeplus.part*')))
if sha256(data).hexdigest() != (packages / 'checksum.txt').read_text().split()[0]:
    raise SystemExit('Incomplete or damaged theme package. Check your checkout.')
with ZipFile(BytesIO(data)) as archive:
    archive.extractall(dest)
print('Restored Sublime+ to', dest)
