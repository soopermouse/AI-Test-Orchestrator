from app.domain.models import ValidationResult
class RequirementValidator:
    def validate(self, requirements, command_results, project_path):
        failed=[c for c in command_results if c.exit_code != 0]
        results=[ValidationResult(name="command execution", status="failed" if failed else "passed", message="One or more commands failed." if failed else "Configured command workflow completed.", evidence={"failed_commands":[c.command for c in failed]} if failed else {})]
        results.append(ValidationResult(name="requirement extraction", status="passed" if requirements else "warning", message=f"Extracted {len(requirements)} candidate requirements.", evidence={"requirements":[r.model_dump() for r in requirements[:20]]}))
        if not (project_path/"README.md").exists(): results.append(ValidationResult(name="documentation", status="warning", message="No README.md detected."))
        return results
