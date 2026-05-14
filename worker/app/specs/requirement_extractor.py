from app.domain.models import RunRequest, Requirement
class RequirementExtractor:
    def extract(self, request: RunRequest, project_path):
        sources=[]
        if request.spec_text: sources.append(("provided_spec", request.spec_text))
        for name in ["SPEC.md","README.md","requirements.md","docs/spec.md"]:
            p=project_path/name
            if p.exists(): sources.append((name, p.read_text(errors="ignore")))
        reqs=[]; counter=1
        for source,text in sources:
            for line in text.splitlines():
                c=line.strip(" -*#\t")
                if len(c)<25: continue
                if any(x in c.lower() for x in ["must","should","shall","user can","system","requirement","feature"]):
                    reqs.append(Requirement(id=f"REQ-{counter:03d}", description=c, source=source)); counter+=1
        if not reqs: reqs.append(Requirement(id="REQ-001", description="Project should install, run, and expose intended functionality.", source="fallback", priority="high"))
        return reqs
