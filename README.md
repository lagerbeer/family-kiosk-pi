# Family Kiosk Pi

A wall-mounted information kiosk for a Raspberry Pi + monitor: Chromium in kiosk mode auto-rotates through a set of full-screen pages — countdown timers, travel countdowns, weather, recurring birthdays/events, and two Google Calendar views — plus a browser-based admin panel to manage all of it without touching a config file over SSH.

Static HTML/CSS/JS pages served by nginx, with a few small PHP endpoints for saving config from the admin panel. No build step, no framework.

## Pages

| Page | Shows |
|---|---|
| `index.html` | Countdown timers (days remaining until each date) |
| `travel.html` | The same timers, styled as a travel/trip countdown list |
| `weather.html` | Current conditions + 4-day forecast, with animated weather icons, via OpenWeatherMap |
| `recurring.html` | Birthdays and annual dates, auto-computing days until the next occurrence |
| `calendar-google-large.html` | Upcoming Google Calendar events, grouped by day |
| `calendar-google-medium.html` | The same events in a denser card grid |
| `admin.html` | Manage rotation pages, timers, recurring events, and weather location |
| `kiosk.html` | Iframe-based rotation viewer with a remote-preview/admin overlay (`Ctrl+Shift+A`) — what the physical display actually runs |

Rotation order, titles, and per-page display duration are all controlled by `pages.json`, editable from the Pages tab in `admin.html`.

## Requirements

- Raspberry Pi (or any Linux box) with a monitor, running a desktop session, Chromium installed
- nginx + PHP-FPM
- An [OpenWeatherMap](https://openweathermap.org/api) API key (free tier is fine)
- A [Google Calendar API key](https://console.cloud.google.com/apis/library/calendar-json.googleapis.com) and the calendar ID you want to display (your Google account email, for your primary calendar)

## Setup

1. Copy everything in this repo to the web root (e.g. `/var/www/kiosk/`), owned by `www-data`:
   ```bash
   sudo cp -r * /var/www/kiosk/
   sudo chown -R www-data:www-data /var/www/kiosk
   ```

2. Create your real config files from the `.example.json` templates — these are gitignored and hold real credentials/personal data:
   ```bash
   cd /var/www/kiosk
   cp weather-config.example.json weather-config.json     # add your OpenWeatherMap key + city
   cp calendar-config.example.json calendar-config.json   # add your Google Calendar API key + calendar ID
   cp timers.example.json timers.json                     # your own countdown timers
   cp recurring.example.json recurring.json                # your own birthdays/annual dates
   sudo chmod 666 weather-config.json calendar-config.json timers.json recurring.json
   ```
   `pages.json` (the rotation list) has no secrets and is included as-is — edit it from the admin panel or by hand.

3. Install the nginx site (`nginx-kiosk.conf`) — update `server_name` for your network first:
   ```bash
   sudo cp nginx-kiosk.conf /etc/nginx/sites-available/kiosk
   sudo ln -s /etc/nginx/sites-available/kiosk /etc/nginx/sites-enabled/
   sudo rm -f /etc/nginx/sites-enabled/default
   sudo systemctl reload nginx
   ```

4. Install the kiosk launcher and autostart entry (adjust the hardcoded paths in `kiosk-launch.sh` if your username or install path differs from `pi`/`/home/pi`):
   ```bash
   sudo cp kiosk-launch.sh /usr/local/bin/kiosk.sh
   sudo chmod +x /usr/local/bin/kiosk.sh
   mkdir -p ~/.config/autostart
   cp kiosk-autostart.desktop ~/.config/autostart/
   ```
   `kiosk-launch.sh` clears the Chromium profile and relaunches on every run — call it again any time you want the on-screen display to pick up config or code changes immediately (otherwise it'll pick them up on its own next page load, since the nginx config disables caching).

5. Reboot, or run `/usr/local/bin/kiosk.sh` directly, to bring up the display.

## Admin panel

Visit `http://<pi-ip>/admin.html` from any browser on the network to add/edit/delete/reorder rotation pages, timers, and recurring events, and to change the weather location.

**There's no login on the admin panel or the PHP save endpoints** — anyone on your local network can reach it. That's an intentional simplicity tradeoff for a household device on a trusted LAN, not an oversight, but worth knowing before you expose this beyond your home network.

## License

[MIT](LICENSE) © 2026 lagerbeer
