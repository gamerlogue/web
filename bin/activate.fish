# Activates the Sail environment: `source bin/activate.fish` from the project root, in fish.
# SiteKit generates it (`sitekit help shell:init`). The shortcuts are here, what they run in bin/sail-exec.

# Shared local CA of the templates: created here, as the user, or Docker creates it as root
mkdir -p ~/.caddy/ca

set -l shortcuts artisan php composer node npm bun psql shell root-shell tinker share open
set -l sail_init (sitekit shell:init fish --stack=laravel $shortcuts </dev/null 2>/dev/null | string collect)

# A sitekit without the command prints something else
if string match -q '# sitekit shell:init*' -- "$sail_init"
    echo $sail_init | source
else
    echo "⚠️  sitekit is missing or older than the shell:init command: no prompt, no `sail help`, only one site at a time" >&2
    set -gx VIRTUAL_ENV $PWD
    function sail; $VIRTUAL_ENV/bin/sail-exec $argv; end
    for name in $shortcuts
        echo "function $name; sail $name \$argv; end" | source
    end
    echo "function deactivate; set -e VIRTUAL_ENV; functions -e sail $shortcuts deactivate; end" | source
end
