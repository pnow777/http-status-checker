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
		<div class="section">
			<div class="container">
				<h2>All Results</h2>

				<ul class="results"> 	
				<?php foreach ($params['response']['all'] as $response) : ?>
						<li><?= $response ?></li>
				<?php endforeach;?>
				</ul>
			</div>

	<?php if($params['response']['success']) : ?>
		<div class="container">
			<h2>Successful Responses (200)</h2>
			<ul class="results"> 	
			<?php foreach ($params['response']['success'] as $response) : ?>
				<li><?= $response ?></li>
			<?php endforeach;?>
			</ul>
		</div>
	<?php endif;?>


	<?php if($params['response']['redirect']) : ?>
		<div class="container">
			<h2>Redirect Responses (30X)</h2>
			<ul class="results"> 	
			<?php foreach ($params['response']['redirect'] as $response) : ?>
				<li><?= $response ?></li>
			<?php endforeach;?>
			</ul>
		</div>
	<?php endif;?>
	
	

	<?php if($params['response']['error']) : ?>
		<div class="container">
			<h2>Error Responses (40X)</h2>
			<ul class="results"> 	
			<?php foreach ($params['response']['error'] as $response) : ?>
				<li><?= $response ?></li>
			<?php endforeach;?>
			</ul>
		</div>
	<?php endif;?>	


		</div>					
	<?php endif;?>

	<?php if ($params['response']) : ?><a href="/"><button class="mt0 mb50">Re-enter</button></a><?php endif;?>

</body>
</html>