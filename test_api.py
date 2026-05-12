import urllib.request
import json

data = json.dumps({"query": "VPN tidak bisa connect."}).encode('utf-8')
req = urllib.request.Request('http://localhost:5000/predict', data=data, headers={'Content-Type': 'application/json'})

try:
    with urllib.request.urlopen(req) as response:
        print("Predict response:", response.read().decode('utf-8'))
except Exception as e:
    print("Predict error:", getattr(e, 'read', lambda: b'No body')().decode('utf-8', errors='ignore'), e)

try:
    with urllib.request.urlopen('http://localhost:5000/sync') as response:
        print("Sync response:", response.read().decode('utf-8'))
except Exception as e:
    print("Sync error:", getattr(e, 'read', lambda: b'No body')().decode('utf-8', errors='ignore'), e)
