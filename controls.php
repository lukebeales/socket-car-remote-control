<?php
	CONST DEVICES = [
		"motor" => [
			"f" => "forward",
			"s" => "stopped",
			"r" => "reverse"
		],
		"servo" => [
			"1" => "1",
			"2" => "2",
			"3" => "3",
			"4" => "4",
			"5" => "5",
			"6" => "6",
			"7" => "7",
			"8" => "8",
			"9" => "9"
		],
		"digital" => [
			"y" => "on",
			"n" => "off"
		]
	];


	$controls = [
		"motor",
		"motor",
		"servo",
		"servo",
		"digital",
		"digital"
	];


	if ($_SERVER['REQUEST_METHOD'] === 'POST') {

		$data = "";

		for ( $i = 0; $i < count($controls); $i++ ) {
			if ( isset($_POST["control_".$i]) ) {
				$data .= $_POST["control_".$i];
			} else {
				$data .= ".";
			}
		}

		file_put_contents("./data.txt", $data);

	}
?>
<html>
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>sockets!</title>
		<style>
			button {
				padding: 5px;
				color: #FFFFFF;
				font-weight: bold;
				font-size: 1em;
			}
			body {
				margin: 0px;
				display: flex;
				flex-direction: column;
				align-content: center;
				justify-content: center;
				align-items: center;
			}
			form {
				margin: 0px;
			}
		</style>
	</head>
	<body>
		<?php
			if ( ! isset($data) ) {
				$data = file_get_contents("./data.txt");
			}
		?>

		<form method="POST">
			<table>
				<tbody>
					<?php for ( $i = 0; $i < count($controls); $i++ ) { ?>
						<tr>
							<td>
								<input type="hidden" name="control_<?=$i; ?>" value="<?=$controls[$i] == "servo" ? "." : substr($data, $i, 1); ?>" />
								<?php foreach ( DEVICES[$controls[$i]] as $key=>$value ) { ?>
									<button type="submit" name="control_<?=$i; ?>"<?=( substr($data, $i, 1) == $key ? ' style="background-color: #FF0000;"' : ''); ?> value="<?=$key; ?>"><?=$value; ?></button>
								<?php } ?>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</form>
	</body>
</html>
