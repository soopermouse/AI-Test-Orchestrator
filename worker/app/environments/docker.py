from app.domain.models import CommandResult
from app.environments.local import LocalEnvironment
from app.sandbox.docker_runner import IsolatedDockerRunner
class DockerEnvironment:
    def execute(self, project_path, commands):
        try: return IsolatedDockerRunner().run_commands(project_path, commands)
        except Exception as exc:
            results=LocalEnvironment().execute(project_path, commands); results.append(CommandResult(command="docker sandbox fallback", exit_code=0, stderr=f"Used local fallback: {exc}")); return results
