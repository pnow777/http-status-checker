
<html lang="en">
<head>
	<title>Http Status Checker</title>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="public/style/style.css">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>


	<div class="container">
		<h1>Http Status Checker</h1>
		<form action="" method="POST">
			<textarea name="urls" placeholder="Paste the URLs, each on a new line..."></textarea>
			<button type="submit">Process</button>
		</form>
		<?php if ($params['message']) : ?>
			<?= $params['message'] ?>
		<?php endif;?>
	</div>

	<?php if ($params['response']) : ?>	
	<div class="container">
		<ul class="results"> 	
		<?php foreach ($params['response'] as $response) : ?>
			<li><?= $response ?></li>
		<?php endforeach;?>
		</ul>
		<a href="/"><button>Re-enter</button></a>
	</div>
	<?php endif;?>
</body>
</html>