var socket = require( 'socket.io' );
var express = require('express');
var app = express();
var server = require('http').createServer(app);
var io = socket.listen( server );
var port = process.env.PORT || 6996;
server.listen(port, function () {
    console.log('Server listening at port %d', port);
});

io.on('connection', function (socket) {
    socket.on( 'new_message', function( data ) {
		io.sockets.emit( 'new_message', {
			comments: data.comments,
			comment_count: data.comment_count,
		});
	});

	socket.on( 'update_dashboard', function( data ) {
		io.sockets.emit( 'update_dashboard', {
			reload: data.reload
		});
	});

	socket.on( 'update_global_conversation', function( data ) {
		io.sockets.emit( 'update_global_conversation', {
			reload: data.reload
		});
	});
});