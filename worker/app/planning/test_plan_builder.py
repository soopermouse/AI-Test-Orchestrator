class TestPlanBuilder:
    def build(self, request, stack, requirements):
        cmds=[]
        if request.install_command: cmds.append(request.install_command)
        elif stack in ["node","vue","react"]: cmds.append("npm install")
        elif stack in ["php","symfony","laravel"]: cmds.append("composer install --no-interaction")
        elif stack == "python": cmds.append("pip install -r requirements.txt")
        if request.build_command: cmds.append(request.build_command)
        elif stack in ["node","vue","react"]: cmds.append("npm run build --if-present")
        if request.test_command: cmds.append(request.test_command)
        elif stack in ["node","vue","react"]: cmds.append("npm test --if-present")
        elif stack in ["php","symfony","laravel"]: cmds.append("vendor/bin/phpunit || true")
        elif stack == "python": cmds.append("pytest || true")
        return cmds
