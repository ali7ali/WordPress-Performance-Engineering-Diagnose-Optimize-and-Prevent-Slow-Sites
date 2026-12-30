import json, sys
from pathlib import Path
from statistics import median

def read(name):
    path = Path('lab-results') / (name + '.jsonl')
    return [json.loads(line) for line in path.read_text().splitlines()]

def metric(row, key):
    if key in ('action', 'wait'):
        return row[key]
    return row['pages'][key]['wait']

base = read('baseline')
runs = read('comparison')
if len(base) != 6 or len(runs) != 36:
    sys.exit('BLOCK incomplete runs')
for row in base + runs:
    if row.get('units') != 2 or row.get('trace'):
        sys.exit('BLOCK incorrect cart or instrumentation still enabled')

def sample(version):
    rows = [row for row in runs if row['mode'] == version]
    if [r['round'] for r in rows] != list(range(1, 13)):
        sys.exit('BLOCK missing or duplicate round')
    return rows

old = sample('old')
candidate = sample(sys.argv[1])
flag = False
print('Metric (ms)           Old median     Candidate        Budget')
for key in ['/', '/shop/', '/product/beanie/', 'cart', 'checkout', 'wait', 'action']:
    noise = [metric(row, key) for row in base]
    mad = median(abs(x - median(noise)) for x in noise)
    before = median(metric(row, key) for row in old)
    after = median(metric(row, key) for row in candidate)
    limit = before + max(40, before * 0.15, 2 * mad)
    print(f'{key:19} {before:12.3f} {after:13.3f} {limit:13.3f}')
    if after > limit:
        print('Investigate', key)
        flag = True
if flag:
    sys.exit('INVESTIGATE timing regression')
print('PASS timing check. Verify isolation and freshness separately.')
