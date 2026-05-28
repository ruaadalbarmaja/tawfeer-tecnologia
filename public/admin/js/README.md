# Real-time Notifications System

## Overview
This system provides real-time notifications for new contact messages in the admin panel.

## Features
- Auto-refresh notifications every 30 seconds
- Visual badge with unread count
- Sound notification for new messages
- Desktop notifications (with permission)
- Automatic pause when tab is hidden
- Smooth UI updates

## How it Works
1. The `notifications.js` script polls the `/admin/notifications/unread` endpoint every 30 seconds
2. When new messages arrive, it updates the notification badge and dropdown
3. Plays a sound and shows desktop notification (if enabled)
4. Automatically pauses when the browser tab is hidden to save resources

## Configuration
You can modify the polling interval in `notifications.js`:
```javascript
this.pollInterval = 30000; // 30 seconds (in milliseconds)
```

## Browser Support
- Modern browsers with Fetch API support
- Desktop notifications require user permission
- Web Audio API for sound notifications
