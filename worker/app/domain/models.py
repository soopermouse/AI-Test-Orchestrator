from pydantic import BaseModel, Field
from typing import Optional, List, Dict, Any
class RunRequest(BaseModel):
    project_name: str
    repo_url: Optional[str] = None
    spec_text: Optional[str] = None
    environment_type: str = "docker"
    install_command: Optional[str] = None
    build_command: Optional[str] = None
    test_command: Optional[str] = None
    healthcheck_url: Optional[str] = None
class Requirement(BaseModel):
    id: str; description: str; source: str="provided"; priority: str="medium"
class CommandResult(BaseModel):
    command: str; exit_code: int; stdout: str=""; stderr: str=""
class ValidationResult(BaseModel):
    name: str; status: str; message: str; evidence: Dict[str, Any] = Field(default_factory=dict)
class RunReport(BaseModel):
    project_name: str; status: str; detected_stack: str; requirements: List[Requirement]; command_results: List[CommandResult]; validation_results: List[ValidationResult]; risks: List[str]; suggested_fixes: List[str]
