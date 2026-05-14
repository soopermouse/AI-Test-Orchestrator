from pathlib import Path
import json
class StackDetector:
    def detect(self, project_path: Path) -> str:
        if (project_path/"CLONE_ERROR.txt").exists(): return "clone_failed"
        if (project_path/"composer.json").exists():
            try:
                data=json.loads((project_path/"composer.json").read_text()); deps={**data.get("require",{}),**data.get("require-dev",{})}
                if "symfony/framework-bundle" in deps: return "symfony"
                if "laravel/framework" in deps: return "laravel"
            except Exception: pass
            return "php"
        if (project_path/"package.json").exists():
            try:
                data=json.loads((project_path/"package.json").read_text()); deps={**data.get("dependencies",{}),**data.get("devDependencies",{})}
                if "vue" in deps: return "vue"
                if "react" in deps or "next" in deps: return "react"
            except Exception: pass
            return "node"
        if (project_path/"requirements.txt").exists() or (project_path/"pyproject.toml").exists(): return "python"
        return "unknown"
