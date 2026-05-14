from fastapi import FastAPI
from app.api.runs import router as runs_router
app = FastAPI(title="VibeTest Worker", description="Project deployment and validation service", version="1.0.0")
app.include_router(runs_router, prefix="/api")
@app.get("/")
def health(): return {"status":"ok","service":"vibetest-worker"}
