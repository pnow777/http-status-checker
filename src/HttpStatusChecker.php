<?php 

declare(strict_types=1);

namespace App;

class HttpStatusChecker
{
	private const LENGTH = 100;
	private array $response = [];
	private array $successData = [];
	private array $redirectData = [];
	private array $errorData = [];
	public string $message;

	public function codeStatus(?string $url): array
	{

	$this->response = [];
	$this->successData = [];
	$this->redirectData = [];
	$this->errorData = [];


	if ($url != '') {

		$urls = explode("\n", $url);
		$length = count($urls);

		$this->loop($urls, $length);

	} elseif ($url === '') {
		$this->response[] = 'Fill in the field with URLs';
	}

	return [		
		'all' => $this->response,
		'success' => $this->successData,
		'redirect' => $this->redirectData,
		'error' => $this->errorData 
	];
}


	private function loop(array $urls, int $length): void
	{
		if ($length > self::LENGTH) {
			$this->message = 'The maximum number of one package is 100 URLs';
			return;
		}

		foreach ($urls as $url) {
			
			$url = trim($url);

			if (empty($url)) {
				$this->response[] = 'Do not enter empty values';
				continue;
			}
			
			if (!filter_var($url, FILTER_VALIDATE_URL)) {
					$this->response[] = "$url - invalid URL";
				continue;
			}
							
			$headers = get_headers($url);

			if ($headers) {
					$this->response[] = "$url code: $headers[0]";
			} else {
					$this->response[] = "$url - no response";
			}

			$status = (int) explode(' ', $headers[0] ?? '')[1];

			if ($status) {
				switch (intdiv($status, 100)) {
					case 2:
						$this->successData[] = "$url";
						break;
					case 3:
						$this->redirectData[] = "$url";
						break;
					case 4:
						$this->errorData[] = "$url";
						break;		
				}
			}
		}
	}
}
