<?php 

declare(strict_types=1);

namespace App;

class HttpStatusChecker
{
	private const LENGTH = 100;
	private array $response = [];
	public string $message;

	public function codeStatus(?string $url)
	{

	$this->response = [];

	if ($url != '') {

		$urls = explode("\n", $url);
		$length = count($urls);

		$this->loop($urls, $length);

	} elseif ($url === '') {
		$this->response[] = 'Fill in the field with URLs';
	}

	return $this->response;
	}

	private function loop(array $urls, int $length)
	{
			foreach ($urls as $url) {
				
				if ($length > self::LENGTH) {
					$this->message = 'The maximum number of one package is 100 URLs';
					break;
				}

				$url = trim($url);

				if (empty($url)) {
					$this->response[] = 'Do not enter empty values';
					continue;
				}
				
				if (!filter_var($url, FILTER_VALIDATE_URL)) {
					 $this->response[] = "$url - invalid URL";
					continue;
				}
								
				$headers = @get_headers($url);

				if ($headers) {
					 $this->response[] = "$url code: $headers[0]";
				} else {
					 $this->response[] = "$url - no response";
				}
			}
	}
}
