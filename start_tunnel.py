import subprocess, time, re

cmd = [r"C:\Program Files (x86)\cloudflared\cloudflared.exe", "tunnel", "--url", "http://localhost:80"]

with open(r"C:\Moodle\tunnel_out.log", "w", encoding="utf-8") as out_f:
    proc = subprocess.Popen(cmd, stdout=out_f, stderr=subprocess.STDOUT)
    print("Started PID:", proc.pid)
    time.sleep(6)

with open(r"C:\Moodle\tunnel_out.log", "r", encoding="utf-8", errors="ignore") as in_f:
    content = in_f.read()
    print("LOG LENGTH:", len(content))
    matches = re.findall(r'https://[a-zA-Z0-9\-\.]+\.trycloudflare\.com', content)
    print("MATCHES:", matches)
    if not matches:
        print("FIRST 500 CHARS OF LOG:")
        print(content[:500])
