import subprocess, uuid
from app.domain.models import CommandResult
from app.security.command_policy import CommandPolicy
class IsolatedDockerRunner:
    def run_commands(self, project_path, commands):
        joined=" && ".join(commands) if commands else "echo no commands"; CommandPolicy().assert_allowed(joined)
        name=f"vibetest-{uuid.uuid4().hex[:12]}"
        docker_cmd=["docker","run","--rm","--name",name,"--network","none","--memory","512m","--cpus","1","-v",f"{project_path}:/workspace:rw","-w","/workspace","python:3.12-slim","bash","-lc",joined]
        try:
            p=subprocess.run(docker_cmd, capture_output=True, text=True, timeout=300)
            return [CommandResult(command=" ".join(docker_cmd), exit_code=p.returncode, stdout=p.stdout[-8000:], stderr=p.stderr[-8000:])]
        except subprocess.TimeoutExpired: return [CommandResult(command="isolated docker run", exit_code=124, stderr="Docker sandbox timed out.")]
