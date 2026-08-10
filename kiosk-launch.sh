#!/bin/bash

# Export display for GUI
export DISPLAY=:0
export XAUTHORITY=/home/pi/.Xauthority

# Log file for debugging
LOG_FILE="/home/pi/kiosk.log"
echo "$(date): Starting kiosk" >> $LOG_FILE

# Wait for desktop to fully load
sleep 15

# Disable screen blanking
xset s off
xset -dpms
xset s noblank

# Hide mouse cursor
unclutter -idle 0.5 -root &

# Kill any existing browsers
pkill -f chromium
sleep 2

# Clear browser cache
rm -rf /home/pi/.cache/chromium/ /home/pi/.config/chromium/ 2>/dev/null

# Run keyring setup
/usr/local/bin/setup-keyring.sh >> $LOG_FILE 2>&1

# Launch browser with ALL flags to prevent popups
chromium-browser \
  --noerrdialogs \
  --disable-infobars \
  --kiosk \
  --incognito \
  --disable-pinch \
  --overscroll-history-navigation=0 \
  --disable-features=TranslateUI \
  --check-for-update-interval=31536000 \
  --disable-session-crashed-bubble \
  --disable-component-update \
  --password-store=basic \
  --disable-notifications \
  --disable-desktop-notifications \
  --disable-gpu \
  --disable-features=PasswordImport \
  --disable-sync \
  http://localhost/kiosk.html \
  >> $LOG_FILE 2>&1 &

echo "$(date): Browser launched with keyring bypass" >> $LOG_FILE
