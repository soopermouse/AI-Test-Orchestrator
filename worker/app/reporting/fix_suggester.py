class FixSuggester:
    def risks(self, commands, stack):
        risks=[]
        if stack == "unknown": risks.append("Could not detect stack; project may be missing manifest files.")
        if stack == "clone_failed": risks.append("Repository clone failed. Check URL and access.")
        if any(c.exit_code != 0 for c in commands): risks.append("Project fails install/build/test execution.")
        return risks
    def suggest(self, commands, validations):
        fixes=[f"Fix failed command: {c.command}. Review stderr and missing dependencies/configuration." for c in commands if c.exit_code != 0]
        if any(v.name == "documentation" and v.status == "warning" for v in validations): fixes.append("Add README.md with setup, environment variables, build/test commands, and expected behavior.")
        return fixes
