<?php
header('Content-Type: application/json');

// Allow from any origin for testing
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Get POST data
$input = file_get_contents('php://input');
$pages = json_decode($input, true);

if ($pages === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

// Save to pages.json
$result = file_put_contents('pages.json', json_encode($pages, JSON_PRETTY_PRINT));

if ($result === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save pages']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Pages saved successfully']);
?>
cat > /var/www/kiosk/save_pages.php << 'EOF'
<?php
header('Content-Type: application/json');

// Allow from any origin for testing
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Get POST data
$input = file_get_contents('php://input');
$pages = json_decode($input, true);

if ($pages === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

// Save to pages.json
$result = file_put_contents('pages.json', json_encode($pages, JSON_PRETTY_PRINT));

if ($result === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save pages']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Pages saved successfully']);
?>
# Copy all your existing HTML files to the new location
cp /home/pi/*.html /var/www/kiosk/ 2>/dev/null
cp /home/pi/*.json /var/www/kiosk/ 2>/dev/null

# If they're in a different location, adjust the path
# For example, if they're in /home/pi/kiosk/:
# cp /home/pi/kiosk/*.html /var/www/kiosk/
# Create nginx config
sudo tee /etc/nginx/sites-available/kiosk << 'EOF'
server {
    listen 80;
    server_name 192.168.0.213 localhost;
    root /var/www/kiosk;
    index kiosk.html index.html;

    location / {
        try_files $uri $uri/ =404;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    }

    # Cache static files
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1d;
    }
}
