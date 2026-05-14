from app.domain.models import RunRequest, RunReport
from app.intake.git_loader import GitLoader
from app.analysis.stack_detector import StackDetector
from app.specs.requirement_extractor import RequirementExtractor
from app.planning.test_plan_builder import TestPlanBuilder
from app.environments.factory import EnvironmentFactory
from app.validation.requirement_validator import RequirementValidator
from app.validation.api_validator import ApiValidator
from app.validation.browser_validator import BrowserValidator
from app.reporting.fix_suggester import FixSuggester
from app.security.secret_scanner import SecretScanner
class TestOrchestrator:
    def run(self, request: RunRequest) -> RunReport:
        project_path = GitLoader().load(request)
        stack = StackDetector().detect(project_path)
        reqs = RequirementExtractor().extract(request, project_path)
        secrets = SecretScanner().scan(project_path)
        plan = TestPlanBuilder().build(request, stack, reqs)
        commands = EnvironmentFactory().create(request.environment_type).execute(project_path, plan)
        validations = RequirementValidator().validate(reqs, commands, project_path)
        api = ApiValidator().check_health_url(request.healthcheck_url)
        if api: validations.append(api)
        validations.append(BrowserValidator().validate_placeholder())
        risks = FixSuggester().risks(commands, stack)
        if secrets: risks.append("Potential secrets detected in: " + ", ".join(secrets[:10]))
        fixes = FixSuggester().suggest(commands, validations)
        status = "failed" if any(v.status == "failed" for v in validations) else "completed"
        return RunReport(project_name=request.project_name,status=status,detected_stack=stack,requirements=reqs,command_results=commands,validation_results=validations,risks=risks,suggested_fixes=fixes)
