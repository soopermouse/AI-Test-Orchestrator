from fastapi import APIRouter
from app.domain.models import RunRequest, RunReport
from app.core.orchestrator import TestOrchestrator
router = APIRouter(tags=["runs"])
@router.post("/runs", response_model=RunReport)
def create_run(request: RunRequest): return TestOrchestrator().run(request)
