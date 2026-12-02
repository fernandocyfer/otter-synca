from pathlib import Path
import json, sys
source = Path(sys.argv[1])
rows = []
current = ''
for line in source.read_text().splitlines():
    if line.startswith('FILE: '):
        current = line[6:]
    elif line.startswith('['):
        try:
            for row in json.loads(line):
                row['file'] = current
                rows.append(row)
        except json.JSONDecodeError:
            pass
source.with_suffix('.normalized.json').write_text(json.dumps(rows, indent=2, ensure_ascii=False))
errors = [row for row in rows if row.get('type', '').upper() == 'ERROR']
warnings = [row for row in rows if row.get('type', '').upper() == 'WARNING']
print('Plugin Check:', len(errors), 'errors,', len(warnings), 'warnings')
for row in rows:
    print(row['type'], row['file'], row.get('line', 0), row['code'])
if not rows and 'No errors found' not in source.read_text() and 'No issues found' not in source.read_text():
    raise SystemExit('No parseable Plugin Check result was found.')
raise SystemExit(1 if errors else 0)
