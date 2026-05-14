import re
SECRET_PATTERNS=[re.compile(r"sk_live_[A-Za-z0-9]+"),re.compile(r"sk_test_[A-Za-z0-9]+"),re.compile(r"AKIA[0-9A-Z]{16}"),re.compile(r"-----BEGIN PRIVATE KEY-----"),re.compile(r"password\s*=\s*['\"][^'\"]+", re.I)]
class SecretScanner:
    def scan(self, project_path):
        findings=[]
        for path in project_path.rglob("*"):
            if not path.is_file(): continue
            try:
                if path.stat().st_size > 500000: continue
                text=path.read_text(errors="ignore")
            except Exception: continue
            if any(p.search(text) for p in SECRET_PATTERNS): findings.append(str(path.relative_to(project_path)))
        return findings
