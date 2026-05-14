import subprocess
from app.domain.models import CommandResult
from app.security.command_policy import CommandPolicy
class LocalEnvironment:
    def execute(self, project_path, commands):
        results=[]; policy=CommandPolicy()
        for cmd in commands:
            try:
                policy.assert_allowed(cmd); p=subprocess.run(cmd, shell=True, cwd=project_path, capture_output=True, text=True, timeout=180)
                results.append(CommandResult(command=cmd, exit_code=p.returncode, stdout=p.stdout[-8000:], stderr=p.stderr[-8000:]))
            except Exception as e: results.append(CommandResult(command=cmd, exit_code=1, stderr=str(e)))
        return results
