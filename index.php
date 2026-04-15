<?php

	$address = '0.0.0.0';
	$port = 9080;

	// Create WebSocket.
	$server = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
	socket_set_option($server, SOL_SOCKET, SO_REUSEADDR, 1);
	if ( socket_bind($server, $address, $port) ) {
		print("socket bound\n");
	}
	if ( socket_listen($server) ) {
		print("socket listening\n");
	}

	while (true) {

		if ( $client = socket_accept($server) ) {
			print("client connected\n");

			// Send WebSocket handshake headers.
			$request = socket_read($client, 5000);
			preg_match('#Sec-WebSocket-Key: (.*)\r\n#', $request, $matches);
			$key = base64_encode(pack(
				'H*',
				sha1($matches[1] . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11')
			));
			$headers = "HTTP/1.1 101 Switching Protocols\r\n";
			$headers .= "Upgrade: websocket\r\n";
			$headers .= "Connection: Upgrade\r\n";
			$headers .= "Sec-WebSocket-Version: 13\r\n";
			$headers .= "Sec-WebSocket-Accept: $key\r\n\r\n";
			socket_write($client, $headers, strlen($headers));

			// Send messages into WebSocket in a loop.
			$led = 3;
			while (true) {

				sleep(1);

				$led++;
				$led = $led > 3 ? 1 : $led;

				$content = '';

				/*
					for ( $i = 1; $i <= 3; $i++ ) {
						$content .= ( $i == $led ) ? '1' : '0';
					}
				*/

				$content = file_get_contents("./data.txt");

				$response = chr(129) . chr(strlen($content)) . $content;

				if ( ! @socket_write($client, $response) ) {
					break;
				}
			}
			print("client disconnected\n");
		}

	}
