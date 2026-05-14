import httpx
from app.domain.models import ValidationResult
class ApiValidator:
    def check_health_url(self, url):
        if not url: return None
        try:
            r=httpx.get(url, timeout=10); return ValidationResult(name="api healthcheck", status="passed" if r.status_code < 500 else "failed", message=f"Healthcheck returned HTTP {r.status_code}", evidence={"url":url,"status_code":r.status_code,"body":r.text[:1000]})
        except Exception as e: return ValidationResult(name="api healthcheck", status="failed", message="Healthcheck failed.", evidence={"url":url,"error":str(e)})
