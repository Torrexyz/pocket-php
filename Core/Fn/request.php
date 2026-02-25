<?php

/** 
 * Make a post type `cURL` request
 * @param string $url Query route
 * @param array $options Query config
 */
function curl_request(string $url, array $options = []): array|string {
  $query = curl_init($url);
  
  $headers = [CURLOPT_RETURNTRANSFER => true] + $options;
  curl_setopt_array($query, $headers);

  $content = curl_exec($query);
  $response = !curl_errno($query) ? [
    'content' => strpos(curl_getinfo($query, CURLINFO_CONTENT_TYPE), 'application/json') !== false ? json_decode($content) : $content,
    'code'    => curl_getinfo($query, CURLINFO_HTTP_CODE),
    'type'    => curl_getinfo($query, CURLINFO_CONTENT_TYPE)
  ] : curl_error($query);

  curl_close($query);
  return $response;
}

/**
 * Make a post type `cURL` request to consume an API
 * @param string $url Query route
 * @param string $apiKey Query Bearer API key
 * @param array $headers Query headers
 * @param array $postFields Query post data
 */
function curl_api_request($url, $apiKey, $headers = [], $postFields = []): array|string {
  return curl_request($url, [
    CURLOPT_POST       => true,
    CURLOPT_POSTFIELDS => $postFields,
    CURLOPT_HTTPHEADER => array_merge(["Authorization: Bearer {$apiKey}"], $headers)
  ]);
}

?>
