importScripts("https://js.pusher.com/beams/service-worker.js");

PusherPushNotifications.onNotificationReceived = ({
    payload,
    pushEvent,
    handleNotification,
}) => {
    console.log("Received notification", payload);
    pushEvent.waitUntil(handleNotification(payload));
};
