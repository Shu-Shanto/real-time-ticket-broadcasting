// Enable pusher logging - don't include this in production
Pusher.logToConsole = true;

var pusher = new Pusher('f3db4926ea225a9c3522', {
cluster: 'ap2'
});

var channel = pusher.subscribe('my-custom-notification');
channel.bind('my-ticket-booking-event', function(data) {
alert(JSON.stringify(data));
});