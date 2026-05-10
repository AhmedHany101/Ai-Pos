<!DOCTYPE html>
<head>
  <title>Pusher Test</title>
  <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
  <script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('d62cd4d44b058aaccc88', {
      cluster: 'eu'
    });

    var channel = pusher.subscribe('orders');
    channel.bind('order-created', function(data) {
      alert(JSON.stringify(data));
    });
  </script>
</head>
<body>
  <h1>Pusher Test</h1>
  <p>
    Try publishing an event to channel <code>orders</code>
    with event name <code>order-created</code>.
  </p>
</body>