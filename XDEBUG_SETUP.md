# Xdebug Setup for VS Code and Docker

## What was installed/configured:

### 1. VS Code Configuration
- **launch.json**: Debug configurations for Xdebug
- **settings.json**: PHP settings
- **extensions.json**: Recommended extensions

### 2. Docker Configuration
- **xdebug.ini**: Custom Xdebug configuration file
- **compose.yaml**: Updated to mount Xdebug config
- **.env**: Added Xdebug environment variables

## How to use Xdebug:

### Step 1: Rebuild Docker containers
```bash
cd invoiceremindr
./vendor/bin/sail down
./vendor/bin/sail build --no-cache
./vendor/bin/sail up -d
```

### Step 2: Verify Xdebug is enabled
```bash
./vendor/bin/sail php -v
```
You should see Xdebug mentioned in the output.

### Step 3: Start debugging in VS Code
1. Open your PHP file
2. Set a breakpoint (click left of line number)
3. Press `F5` or click the "Run and Debug" icon
4. Select "Listen for Xdebug"
5. Make a request to your Laravel app (browser or API client)
6. VS Code will stop at your breakpoint

## Configuration Details:

### Xdebug Settings:
- **Port**: 9003 (default Xdebug 3.x port)
- **Mode**: develop,debug
- **Client Host**: host.docker.internal (Docker to host)
- **IDE Key**: VSCODE

### Path Mappings:
- Docker: `/var/www/html`
- Local: `${workspaceFolder}/invoiceremindr`

## Troubleshooting:

### If debugging doesn't work:

1. Check Xdebug is loaded:
```bash
./vendor/bin/sail php -m | grep xdebug
```

2. Check Xdebug log:
```bash
./vendor/bin/sail exec laravel.test cat /tmp/xdebug.log
```

3. Verify port 9003 is not blocked:
```bash
lsof -i :9003
```

4. Ensure Docker containers are running:
```bash
./vendor/bin/sail ps
```

### If you need to disable Xdebug temporarily:
Edit `.env` and change:
```
SAIL_XDEBUG_MODE=off
```
Then restart containers:
```bash
./vendor/bin/sail restart
```

## Extension Installed:
- **xdebug.php-debug**: Already installed ✅

## Additional Recommended Extension:
```vscode-extensions
bmewburn.vscode-intelephense-client
```

This extension provides better PHP IntelliSense and code completion.

## Quick Commands:

Start debugging: `F5`
Stop debugging: `Shift+F5`
Step over: `F10`
Step into: `F11`
Step out: `Shift+F11`
Continue: `F5`
