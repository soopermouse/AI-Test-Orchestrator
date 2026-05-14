DANGEROUS_PATTERNS=["rm -rf /","mkfs","dd if=",":(){ :|:& };:","curl | bash","wget | sh","sudo ","chmod -r 777 /","chmod -R 777 /"]
class CommandPolicy:
    def assert_allowed(self, command):
        low=command.lower()
        for p in DANGEROUS_PATTERNS:
            if p.lower() in low: raise ValueError(f"Blocked dangerous command pattern: {p}")
