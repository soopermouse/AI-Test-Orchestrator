from app.domain.models import ValidationResult
class BrowserValidator:
    def validate_placeholder(self): return ValidationResult(name="browser validation", status="skipped", message="Playwright browser validation is planned but not enabled in this scaffold.")
