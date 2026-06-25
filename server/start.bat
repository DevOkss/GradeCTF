@echo off
echo ===================================
echo   GradeCTF WebSocket Server
echo ===================================
echo.

cd /d "%~dp0"

if not exist node_modules (
    echo Installing dependencies...
    npm install
    echo.
)

echo Starting WebSocket server on port 3001...
echo Press Ctrl+C to stop.
echo.
node ws-server.js
