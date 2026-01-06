ps aux | grep chromium-browser | awk ' { print $2 } ' | xargs kill -9 
chromium-browser http://presensi.banyuwangikab.go.id/monitor --display=:0.0 --kiosk --disable-restore-session-state --disable-sync --disable-translate --disk-cache-size=1 --media-cache-size=1 --no-first-run -disable-desktop-notifications --incognito --no-proxy-server &

