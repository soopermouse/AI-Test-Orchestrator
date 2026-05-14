from app.environments.local import LocalEnvironment
from app.environments.docker import DockerEnvironment
class EnvironmentFactory:
    def create(self, environment_type): return DockerEnvironment() if environment_type == "docker" else LocalEnvironment()
