from pathlib import Path
import tempfile, subprocess
from app.domain.models import RunRequest
class GitLoader:
    def load(self, request: RunRequest) -> Path:
        workspace = Path(tempfile.mkdtemp(prefix="vibetest-"))
        if request.repo_url:
            target = workspace / "repo"
            res = subprocess.run(["git","clone","--depth","1",request.repo_url,str(target)], capture_output=True, text=True, timeout=120)
            if res.returncode != 0:
                target.mkdir(exist_ok=True); (target/"CLONE_ERROR.txt").write_text(res.stderr)
            return target
        target = workspace / "inline"; target.mkdir(); (target/"SPEC.md").write_text(request.spec_text or "No spec provided."); return target
