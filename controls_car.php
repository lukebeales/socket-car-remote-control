<?php
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {

		$data = "";

		$data .= ( isset($_POST["steering"]) && $_POST["steering"] >= 1 && $_POST["steering"] <= 9 ) ? $_POST["steering"]: "5";
		$data .= ( isset($_POST["direction"]) && in_array($_POST["direction"], ["f", "s", "r"]) ) ? $_POST["direction"]: "s";

		file_put_contents("./data.txt", $data);

	}
?>
<html>
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>drive!</title>
		<style>
			button {
				padding: 15px;
				color: #FFFFFF;
				font-weight: bold;
				font-size: 2em;
			}
			body {
				margin: 0px;
				height: 100%;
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

		<table>
			<tbody>
				<?php foreach ( ["f" => "↑", "s" => "-", "r" => "↓"] as $direction=>$symbol2 ) { ?>
					<tr>
					<?php foreach ( ["1" => "←", "5" => "-", "9" => "→"] as $steering=>$symbol1 ) { ?>
						<td>
							<form method="POST">
								<input type="hidden" name="steering" value="<?=$steering; ?>" />
								<input type="hidden" name="direction" value="<?=$direction; ?>" />
								<button type="submit"<?=( $steering.$direction == $data ? ' style="background-color: #FF0000;"' : ''); ?>><?=$symbol1.$symbol2; ?></button>
							</form>
						</td>
					<?php } ?>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	</body>
</html>
